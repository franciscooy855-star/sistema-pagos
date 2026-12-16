<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestamo_id')->constrained('prestamos')->restrictOnDelete();
            $table->unsignedInteger('numero_cuota');

            // Control de Trato / Prórroga
            $table->boolean('es_trato')->default(false)->comment('0=Original, 1=Generada por trato');
            $table->foreignId('cuota_origen_id')->nullable()->constrained('cuotas')->nullOnDelete();

            $table->decimal('monto_base', 10, 2)->comment('Cuota redondeada a entero o saldo arrastrado');
            $table->decimal('porcentaje_interes_extra', 5, 2)->default(0.00);
            $table->decimal('monto_interes_extra', 10, 2)->default(0.00);
            $table->decimal('monto_total', 10, 2);
            $table->decimal('monto_pagado', 10, 2)->default(0.00);
            $table->decimal('saldo_cuota', 10, 2);

            $table->date('fecha_vencimiento');
            $table->dateTime('fecha_pago_completo')->nullable()->comment('Fecha y hora boliviana de cancelación');
            $table->enum('estado', ['pendiente', 'parcial', 'pagada', 'vencida', 'reprogramada'])->default('pendiente');
            $table->string('observacion', 255)->nullable();
            $table->timestamps();

            $table->index(['prestamo_id', 'estado'], 'idx_cuotas_prestamo_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cuotas');
    }
};