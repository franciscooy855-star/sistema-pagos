<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'ci',
        'nombres',
        'apellidos',
        'telefono',
        'direccion',
        'referencia',
        'estado',
        'observaciones',
        'user_id',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'cliente_id')->latest('fecha_prestamo');
    }

    public function prestamosActivos()
    {
        return $this->hasMany(Prestamo::class, 'cliente_id')
            ->whereIn('estado', ['activo', 'en_mora']);
    }

    // Accesor para mostrar nombre completo: $cliente->nombre_completo
    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombres} {$this->apellidos}");
    }

    // Scope para filtrar solo clientes activos
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }
}