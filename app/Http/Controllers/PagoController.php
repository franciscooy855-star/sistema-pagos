<?php

namespace App\Http\Controllers;

use App\Models\Cuota;
use App\Models\Pago;
use App\Models\Prestamo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pago::with(['prestamo.cliente', 'cuota', 'usuario']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('prestamo.cliente', function ($q) use ($buscar) {
                $q->where('ci', 'like', "%{$buscar}%")
                  ->orWhere('nombres', 'like', "%{$buscar}%")
                  ->orWhere('apellidos', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_pago', $request->fecha);
        }

        $pagos = $query->orderByDesc('fecha_pago')->paginate(15)->withQueryString();

        return view('pagos.index', compact('pagos'));
    }

    /**
     * Pagar una cuota (completa, abono parcial normal o pago parcial + trato de nueva cuota con interés extra)
     */
    public function pagarCuota(Request $request, Cuota $cuota)
    {
        $prestamo = $cuota->prestamo;

        if (in_array($cuota->estado, ['pagada', 'reprogramada'])) {
            return back()->with('error', 'Esta cuota ya fue cancelada o reprogramada.');
        }

        $datos = $request->validate([
            'monto_pagado' => ['required', 'numeric', 'min:1', 'max:' . $cuota->saldo_cuota],
            'metodo_pago' => ['required', Rule::in(['efectivo', 'qr', 'transferencia'])],
            'crear_trato' => ['nullable', 'boolean'],
            'porcentaje_interes_extra' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'nueva_fecha_vencimiento' => ['nullable', 'date', 'after_or_equal:today'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        $ahora = Carbon::now('America/La_Paz');
        $montoPagado = (float) $datos['monto_pagado'];
        $saldoRestanteCuota = round((float) $cuota->saldo_cuota - $montoPagado, 2);
        $crearTrato = $request->boolean('crear_trato') && $saldoRestanteCuota > 0;

        if ($crearTrato && empty($datos['nueva_fecha_vencimiento'])) {
            return back()->withInput()->with('error', 'Debes indicar la fecha de vencimiento para la nueva cuota del trato.');
        }

        DB::transaction(function () use ($prestamo, $cuota, $datos, $ahora, $montoPagado, $saldoRestanteCuota, $crearTrato) {
            $tipoPago = $saldoRestanteCuota <= 0 ? 'cuota_completa' : 'pago_parcial';

            // 1. Registrar el ingreso real de dinero con hora boliviana
            Pago::create([
                'prestamo_id' => $prestamo->id,
                'cuota_id' => $cuota->id,
                'user_id' => auth()->id(),
                'monto_pagado' => $montoPagado,
                'monto_a_cuota' => $montoPagado,
                'monto_a_mora' => 0,
                'tipo_pago' => $tipoPago,
                'metodo_pago' => $datos['metodo_pago'],
                'fecha_pago' => $ahora,
                'observacion' => $datos['observacion'] ?? ($crearTrato ? 'Pago parcial con trato de nueva cuota' : null),
            ]);

            if ($crearTrato) {
                // 2A. Caso TRATO (ej: cuota 3 era 200, pagó 100 -> se crea cuota 4 con los 100 + interés extra)
                $cuota->update([
                    'monto_pagado' => (float) $cuota->monto_pagado + $montoPagado,
                    'saldo_cuota' => 0,
                    'fecha_pago_completo' => $ahora,
                    'estado' => 'reprogramada',
                    'observacion' => 'Saldo de Bs ' . number_format($saldoRestanteCuota, 2) . ' pasado a nueva cuota por trato',
                ]);

                $porcentajeExtra = (float) ($datos['porcentaje_interes_extra'] ?? 0);
                $interesExtra = ceil($saldoRestanteCuota * ($porcentajeExtra / 100));
                $montoNuevaCuota = $saldoRestanteCuota + $interesExtra;
                $nuevoNumeroCuota = $prestamo->cuotas()->max('numero_cuota') + 1;

                Cuota::create([
                    'prestamo_id' => $prestamo->id,
                    'numero_cuota' => $nuevoNumeroCuota,
                    'es_trato' => true,
                    'cuota_origen_id' => $cuota->id,
                    'monto_base' => $saldoRestanteCuota,
                    'porcentaje_interes_extra' => $porcentajeExtra,
                    'monto_interes_extra' => $interesExtra,
                    'monto_total' => $montoNuevaCuota,
                    'monto_pagado' => 0,
                    'saldo_cuota' => $montoNuevaCuota,
                    'fecha_vencimiento' => $datos['nueva_fecha_vencimiento'],
                    'estado' => 'pendiente',
                    'observacion' => "Trato generado desde cuota #{$cuota->numero_cuota}",
                ]);

                // Actualiza totales del préstamo y extiende fecha vencimiento si el trato supera la anterior
                $nuevaFechaLimite = Carbon::parse($datos['nueva_fecha_vencimiento'])->gt($prestamo->fecha_vencimiento)
                    ? $datos['nueva_fecha_vencimiento']
                    : $prestamo->fecha_vencimiento;

                $prestamo->update([
                    'numero_cuotas' => $nuevoNumeroCuota,
                    'monto_total' => (float) $prestamo->monto_total + $interesExtra,
                    'saldo_pendiente' => max(0, (float) $prestamo->saldo_pendiente - $montoPagado + $interesExtra),
                    'fecha_vencimiento' => $nuevaFechaLimite,
                ]);
            } else {
                // 2B. Pago normal (completo o parcial sin trato)
                $nuevoMontoPagado = (float) $cuota->monto_pagado + $montoPagado;

                $cuota->update([
                    'monto_pagado' => $nuevoMontoPagado,
                    'saldo_cuota' => $saldoRestanteCuota,
                    'fecha_pago_completo' => $saldoRestanteCuota <= 0 ? $ahora : null,
                    'estado' => $saldoRestanteCuota <= 0 ? 'pagada' : 'parcial',
                ]);

                $nuevoSaldoPrestamo = max(0, round((float) $prestamo->saldo_pendiente - $montoPagado, 2));

                $prestamo->update([
                    'saldo_pendiente' => $nuevoSaldoPrestamo,
                    'estado' => $nuevoSaldoPrestamo <= 0 ? 'pagado' : $prestamo->estado,
                ]);
            }
        });

        return redirect()->route('prestamos.show', $prestamo)
            ->with('success', $crearTrato
                ? 'Pago parcial registrado y nueva cuota de trato generada con éxito.'
                : 'Pago registrado correctamente.');
    }

    /**
     * Pagar mora acumulada del préstamo
     */
    public function pagarMora(Request $request, Prestamo $prestamo)
    {
        if ($prestamo->mora_acumulada <= 0) {
            return back()->with('error', 'Este préstamo no tiene mora pendiente.');
        }

        $datos = $request->validate([
            'monto_pagado' => ['required', 'numeric', 'min:1', 'max:' . $prestamo->mora_acumulada],
            'metodo_pago' => ['required', Rule::in(['efectivo', 'qr', 'transferencia'])],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        $ahora = Carbon::now('America/La_Paz');
        $montoMora = (float) $datos['monto_pagado'];

        DB::transaction(function () use ($prestamo, $datos, $ahora, $montoMora) {
            Pago::create([
                'prestamo_id' => $prestamo->id,
                'cuota_id' => null,
                'user_id' => auth()->id(),
                'monto_pagado' => $montoMora,
                'monto_a_cuota' => 0,
                'monto_a_mora' => $montoMora,
                'tipo_pago' => 'solo_mora',
                'metodo_pago' => $datos['metodo_pago'],
                'fecha_pago' => $ahora,
                'observacion' => $datos['observacion'] ?? 'Pago de mora acumulada',
            ]);

            $nuevaMora = max(0, round((float) $prestamo->mora_acumulada - $montoMora, 2));
            $nuevoSaldo = max(0, round((float) $prestamo->saldo_pendiente - $montoMora, 2));

            $prestamo->update([
                'mora_acumulada' => $nuevaMora,
                'saldo_pendiente' => $nuevoSaldo,
                'estado' => $nuevoSaldo <= 0 ? 'pagado' : $prestamo->estado,
            ]);
        });

        return redirect()->route('prestamos.show', $prestamo)
            ->with('success', 'Pago de mora registrado correctamente.');
    }
}