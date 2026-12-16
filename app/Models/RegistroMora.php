<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroMora extends Model
{
    use HasFactory;

    protected $table = 'registro_moras';

    protected $fillable = [
        'prestamo_id',
        'fecha_mora',
        'dias_retraso',
        'saldo_base_calculo',
        'monto_mora_dia',
    ];

    protected $casts = [
        'fecha_mora' => 'date',
        'saldo_base_calculo' => 'decimal:2',
        'monto_mora_dia' => 'decimal:2',
    ];

    // Relaciones
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }
}