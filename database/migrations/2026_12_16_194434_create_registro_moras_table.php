<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registro_moras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prestamo_id')->constrained('prestamos')->restrictOnDelete();
            $table->date('fecha_mora');
            $table->unsignedInteger('dias_retraso');
            $table->decimal('saldo_base_calculo', 10, 2);
            $table->decimal('monto_mora_dia', 10, 2);
            $table->timestamps();

            $table->unique(['prestamo_id', 'fecha_mora'], 'uq_mora_prestamo_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_moras');
    }
};