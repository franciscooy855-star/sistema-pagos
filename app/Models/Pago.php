<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'prestamo_id',
        'cuota_id',
        'user_id',
        'monto_pagado',
        'monto_a_cuota',
        'monto_a_mora',
        'tipo_pago',
        'metodo_pago',
        'fecha_pago',
        'observacion',
    ];

    protected $casts = [
        'monto_pagado' => 'decimal:2',
        'monto_a_cuota' => 'decimal:2',
        'monto_a_mora' => 'decimal:2',
        'fecha_pago' => 'datetime',
    ];

    // Relaciones
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    public function cuota()
    {
        return $this->belongsTo(Cuota::class, 'cuota_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}