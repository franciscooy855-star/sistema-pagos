<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuota extends Model
{
    use HasFactory;

    protected $table = 'cuotas';

    protected $fillable = [
        'prestamo_id',
        'numero_cuota',
        'es_trato',
        'cuota_origen_id',
        'monto_base',
        'porcentaje_interes_extra',
        'monto_interes_extra',
        'monto_total',
        'monto_pagado',
        'saldo_cuota',
        'fecha_vencimiento',
        'fecha_pago_completo',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'es_trato' => 'boolean',
        'monto_base' => 'decimal:2',
        'porcentaje_interes_extra' => 'decimal:2',
        'monto_interes_extra' => 'decimal:2',
        'monto_total' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'saldo_cuota' => 'decimal:2',
        'fecha_vencimiento' => 'date',
        'fecha_pago_completo' => 'datetime',
    ];

    // Relaciones
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    // Si es una cuota creada por trato (ej. 4ta cuota), apunta a la cuota reprogramada
    public function cuotaOrigen()
    {
        return $this->belongsTo(Cuota::class, 'cuota_origen_id');
    }

    // Si esta cuota fue reprogramada, apunta a la nueva cuota de trato
    public function cuotaTrato()
    {
        return $this->hasOne(Cuota::class, 'cuota_origen_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'cuota_id');
    }
}