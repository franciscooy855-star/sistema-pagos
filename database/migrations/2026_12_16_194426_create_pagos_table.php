<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestamo_id')->constrained('prestamos')->restrictOnDelete();
            $table->foreignId('cuota_id')->nullable()->constrained('cuotas')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            $table->decimal('monto_pagado', 10, 2);
            $table->decimal('monto_a_cuota', 10, 2)->default(0.00);
            $table->decimal('monto_a_mora', 10, 2)->default(0.00);

            $table->enum('tipo_pago', ['cuota_completa', 'pago_parcial', 'solo_mora', 'liquidacion_enganche'])->default('cuota_completa');
            $table->enum('metodo_pago', ['efectivo', 'qr', 'transferencia'])->default('efectivo');
            $table->dateTime('fecha_pago')->comment('Fecha y hora boliviana exacta del cobro');
            $table->string('observacion', 255)->nullable();
            $table->timestamps();

            $table->index('prestamo_id', 'idx_pagos_prestamo');
            $table->index('fecha_pago', 'idx_pagos_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};