<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $table = 'prestamos';

    protected $fillable = [
        'cliente_id',
        'user_id',
        'es_enganche',
        'prestamo_anterior_id',
        'monto_capital',
        'monto_descontado_deuda',
        'monto_entregado',
        'porcentaje_interes',
        'porcentaje_interes_extra_semana',
        'monto_interes',
        'monto_interes_extra_semanas',
        'monto_total',
        'saldo_pendiente',
        'numero_cuotas',
        'semanas_extra',
        'frecuencia_pago',
        'plazo_dias',
        'fecha_prestamo',
        'fecha_vencimiento',
        'tipo_mora',
        'valor_mora_diaria',
        'dias_mora',
        'mora_acumulada',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'es_enganche' => 'boolean',
        'monto_capital' => 'decimal:2',
        'monto_descontado_deuda' => 'decimal:2',
        'monto_entregado' => 'decimal:2',
        'porcentaje_interes' => 'decimal:2',
        'porcentaje_interes_extra_semana' => 'decimal:2',
        'monto_interes' => 'decimal:2',
        'monto_interes_extra_semanas' => 'decimal:2',
        'monto_total' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'valor_mora_diaria' => 'decimal:2',
        'mora_acumulada' => 'decimal:2',
        'fecha_prestamo' => 'datetime',
        'fecha_vencimiento' => 'date',
    ];

    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Si este préstamo fue un enganche, apunta al préstamo anterior liquidado
    public function prestamoAnterior()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_anterior_id');
    }

    // Si este préstamo fue renovado por uno nuevo
    public function prestamoRenovacion()
    {
        return $this->hasOne(Prestamo::class, 'prestamo_anterior_id');
    }

    public function cuotas()
    {
        return $this->hasMany(Cuota::class, 'prestamo_id')->orderBy('numero_cuota');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'prestamo_id')->latest('fecha_pago');
    }

    public function registroMoras()
    {
        return $this->hasMany(RegistroMora::class, 'prestamo_id')->latest('fecha_mora');
    }
}