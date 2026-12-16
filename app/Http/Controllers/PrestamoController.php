<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cuota;
use App\Models\Pago;
use App\Models\Prestamo;
use App\Models\RegistroMora;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        self::actualizarMoras();

        $query = Prestamo::with(['cliente', 'usuario', 'prestamoAnterior']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('cliente', function ($q) use ($buscar) {
                $q->where('ci', 'like', "%{$buscar}%")
                  ->orWhere('nombres', 'like', "%{$buscar}%")
                  ->orWhere('apellidos', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $prestamos = $query->orderByDesc('fecha_prestamo')->paginate(10)->withQueryString();

        return view('prestamos.index', compact('prestamos'));
    }

    public function create(Request $request)
    {
        self::actualizarMoras();

        $clientes = Cliente::activos()->with('prestamosActivos')->orderBy('nombres')->get();
        $clienteSeleccionado = $request->get('cliente_id');

        return view('prestamos.create', compact('clientes', 'clienteSeleccionado'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'monto_capital' => ['required', 'numeric', 'min:1'],
            'porcentaje_interes' => ['required', 'numeric', 'min:0', 'max:500'],
            'porcentaje_interes_extra_semana' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'numero_cuotas' => ['required', 'integer', 'min:3', 'max:100'],
            'frecuencia_pago' => ['required', Rule::in(['diario', 'semanal', 'quincenal', 'mensual'])],
            'plazo_dias' => ['required', 'integer', 'min:1'],
            'tipo_mora' => ['required', Rule::in(['porcentaje_diario', 'monto_fijo_diario', 'proporcional_interes'])],
            'valor_mora_diaria' => ['nullable', 'numeric', 'min:0'],
            'es_enganche' => ['nullable', 'boolean'],
            'prestamo_anterior_id' => ['nullable', 'exists:prestamos,id'],
            'observaciones' => ['nullable', 'string'],
        ], [
            'numero_cuotas.min' => 'La cantidad mínima permitida es de 3 cuotas.',
        ]);

        self::actualizarMoras($datos['cliente_id']);

        $ahora = Carbon::now('America/La_Paz');
        $esEnganche = $request->boolean('es_enganche');
        $prestamoAnterior = null;
        $montoDescontado = 0;

        if ($esEnganche) {
            $prestamoAnterior = Prestamo::where('id', $datos['prestamo_anterior_id'])
                ->where('cliente_id', $datos['cliente_id'])
                ->whereIn('estado', ['activo', 'en_mora'])
                ->first();

            if (!$prestamoAnterior) {
                return back()->withInput()->with('error', 'No se encontró un préstamo pendiente válido para hacer enganche.');
            }

            $montoDescontado = (float) $prestamoAnterior->saldo_pendiente;

            if ((float) $datos['monto_capital'] <= $montoDescontado) {
                return back()->withInput()->with('error', "El monto del nuevo préstamo debe ser mayor a la deuda pendiente (Bs {$montoDescontado}).");
            }
        }

        // 1. Interés base (cubre hasta las primeras 3 cuotas / 21 días)
        $montoCapital = (float) $datos['monto_capital'];
        $montoEntregado = $montoCapital - $montoDescontado;
        $montoInteresBase = round($montoCapital * ((float) $datos['porcentaje_interes'] / 100), 2);

        // 2. Interés adicional por cada semana/cuota extra a partir de la 4ta cuota
        $numeroCuotas = (int) $datos['numero_cuotas'];
        $semanasExtra = max(0, $numeroCuotas - 3);
        $porcentajeExtraManual = $datos['porcentaje_interes_extra_semana'] ?? null;

        if ($semanasExtra > 0) {
            if ($porcentajeExtraManual !== null && $porcentajeExtraManual !== '') {
                $interesPorSemanaExtra = $montoCapital * ((float) $porcentajeExtraManual / 100);
            } else {
                // Regla proporcional de 21 días (3 semanas): (interesBase / 21) * 7 = interesBase / 3
                $interesPorSemanaExtra = $montoInteresBase / 3;
            }
            $montoInteresExtraSemanas = round($interesPorSemanaExtra * $semanasExtra, 2);
        } else {
            $montoInteresExtraSemanas = 0.00;
            $porcentajeExtraManual = null;
        }

        // 3. Total y redondeo de cuotas a entero hacia arriba
        $montoInteresTotal = round($montoInteresBase + $montoInteresExtraSemanas, 2);
        $totalBase = $montoCapital + $montoInteresTotal;
        $montoPorCuota = ceil($totalBase / $numeroCuotas);
        $montoTotalFinal = $montoPorCuota * $numeroCuotas;

        $plazoDias = (int) $datos['plazo_dias'];
        $fechaVencimiento = $ahora->copy()->addDays($plazoDias)->toDateString();

        $prestamo = DB::transaction(function () use (
            $datos, $ahora, $esEnganche, $prestamoAnterior, $montoCapital,
            $montoDescontado, $montoEntregado, $porcentajeExtraManual,
            $montoInteresTotal, $montoInteresExtraSemanas, $montoTotalFinal,
            $numeroCuotas, $semanasExtra, $montoPorCuota, $plazoDias, $fechaVencimiento
        ) {
            if ($esEnganche && $prestamoAnterior) {
                $prestamoAnterior->cuotas()
                    ->whereIn('estado', ['pendiente', 'parcial', 'vencida'])
                    ->update([
                        'monto_pagado' => DB::raw('monto_total'),
                        'saldo_cuota' => 0,
                        'fecha_pago_completo' => $ahora,
                        'estado' => 'pagada',
                        'observacion' => 'Liquidada mediante enganche/renovación',
                    ]);

                Pago::create([
                    'prestamo_id' => $prestamoAnterior->id,
                    'cuota_id' => null,
                    'user_id' => auth()->id(),
                    'monto_pagado' => $montoDescontado,
                    'monto_a_cuota' => max(0, $montoDescontado - $prestamoAnterior->mora_acumulada),
                    'monto_a_mora' => min($montoDescontado, $prestamoAnterior->mora_acumulada),
                    'tipo_pago' => 'liquidacion_enganche',
                    'metodo_pago' => 'efectivo',
                    'fecha_pago' => $ahora,
                    'observacion' => 'Cancelación de saldo pendiente por renovación (enganche)',
                ]);

                $prestamoAnterior->update([
                    'saldo_pendiente' => 0,
                    'estado' => 'renovado',
                ]);
            }

            $nuevoPrestamo = Prestamo::create([
                'cliente_id' => $datos['cliente_id'],
                'user_id' => auth()->id(),
                'es_enganche' => $esEnganche,
                'prestamo_anterior_id' => $prestamoAnterior?->id,
                'monto_capital' => $montoCapital,
                'monto_descontado_deuda' => $montoDescontado,
                'monto_entregado' => $montoEntregado,
                'porcentaje_interes' => $datos['porcentaje_interes'],
                'porcentaje_interes_extra_semana' => $porcentajeExtraManual,
                'monto_interes' => $montoInteresTotal,
                'monto_interes_extra_semanas' => $montoInteresExtraSemanas,
                'monto_total' => $montoTotalFinal,
                'saldo_pendiente' => $montoTotalFinal,
                'numero_cuotas' => $numeroCuotas,
                'semanas_extra' => $semanasExtra,
                'frecuencia_pago' => $datos['frecuencia_pago'],
                'plazo_dias' => $plazoDias,
                'fecha_prestamo' => $ahora,
                'fecha_vencimiento' => $fechaVencimiento,
                'tipo_mora' => $datos['tipo_mora'],
                'valor_mora_diaria' => $datos['valor_mora_diaria'] ?? 0,
                'dias_mora' => 0,
                'mora_acumulada' => 0,
                'estado' => 'activo',
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            for ($i = 1; $i <= $numeroCuotas; $i++) {
                $fechaCuota = match ($datos['frecuencia_pago']) {
                    'diario' => $ahora->copy()->addDays($i),
                    'semanal' => $ahora->copy()->addDays($i * 7),
                    'quincenal' => $ahora->copy()->addDays($i * 15),
                    'mensual' => $ahora->copy()->addMonths($i),
                };

                Cuota::create([
                    'prestamo_id' => $nuevoPrestamo->id,
                    'numero_cuota' => $i,
                    'es_trato' => false,
                    'monto_base' => $montoPorCuota,
                    'porcentaje_interes_extra' => 0,
                    'monto_interes_extra' => 0,
                    'monto_total' => $montoPorCuota,
                    'monto_pagado' => 0,
                    'saldo_cuota' => $montoPorCuota,
                    'fecha_vencimiento' => $fechaCuota->toDateString(),
                    'estado' => 'pendiente',
                ]);
            }

            return $nuevoPrestamo;
        });

        return redirect()->route('prestamos.show', $prestamo)
            ->with('success', "Préstamo creado. Efectivo entregado al cliente: Bs " . number_format($montoEntregado, 2));
    }

    public function show(Prestamo $prestamo)
    {
        self::actualizarMoras($prestamo->cliente_id);

        $prestamo->load([
            'cliente',
            'usuario',
            'prestamoAnterior',
            'prestamoRenovacion',
            'cuotas.cuotaOrigen',
            'pagos.usuario',
            'registroMoras',
        ]);

        return view('prestamos.show', compact('prestamo'));
    }

    /**
     * Calcula y registra la mora diaria automáticamente desde el día siguiente al plazo (ej. día 22).
     */
    public static function actualizarMoras(?int $clienteId = null): void
    {
        $hoy = Carbon::today('America/La_Paz');

        $query = Prestamo::whereIn('estado', ['activo', 'en_mora'])
            ->where('saldo_pendiente', '>', 0);

        if ($clienteId) {
            $query->where('cliente_id', $clienteId);
        }

        $prestamos = $query->get();

        foreach ($prestamos as $prestamo) {
            // Marca como vencidas las cuotas individuales cuya fecha ya pasó
            $prestamo->cuotas()
                ->whereIn('estado', ['pendiente', 'parcial'])
                ->whereDate('fecha_vencimiento', '<', $hoy->toDateString())
                ->update(['estado' => 'vencida']);

            // Si aún está dentro del plazo pactado (ej. día 1 al 21), no genera mora
            $fechaVencimiento = Carbon::parse($prestamo->fecha_vencimiento, 'America/La_Paz')->startOfDay();
            if ($hoy->lte($fechaVencimiento)) {
                continue;
            }

            // Recorre cada día atrasado desde el día 22 hasta hoy
            $fechaCursor = $fechaVencimiento->copy()->addDay();
            $diaRetraso = 1;

            while ($fechaCursor->lte($hoy)) {
                $fechaStr = $fechaCursor->toDateString();

                $yaRegistrada = RegistroMora::where('prestamo_id', $prestamo->id)
                    ->whereDate('fecha_mora', $fechaStr)
                    ->exists();

                if (!$yaRegistrada) {
                    $saldoBase = (float) $prestamo->saldo_pendiente;

                    $moraDia = match ($prestamo->tipo_mora) {
                        'monto_fijo_diario' => (float) $prestamo->valor_mora_diaria,
                        'porcentaje_diario' => ceil($saldoBase * ((float) $prestamo->valor_mora_diaria / 100)),
                        'proporcional_interes' => ceil((float) $prestamo->monto_interes / max(1, (int) $prestamo->plazo_dias)),
                    };

                    if ($moraDia > 0) {
                        RegistroMora::create([
                            'prestamo_id' => $prestamo->id,
                            'fecha_mora' => $fechaStr,
                            'dias_retraso' => $diaRetraso,
                            'saldo_base_calculo' => $saldoBase,
                            'monto_mora_dia' => $moraDia,
                        ]);

                        $prestamo->dias_mora = $diaRetraso;
                        $prestamo->mora_acumulada = (float) $prestamo->mora_acumulada + $moraDia;
                        $prestamo->saldo_pendiente = $saldoBase + $moraDia;
                        $prestamo->estado = 'en_mora';
                        $prestamo->save();
                    }
                }

                $fechaCursor->addDay();
                $diaRetraso++;
            }
        }
    }
}