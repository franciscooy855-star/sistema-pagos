<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            $table->unsignedInteger('semanas_extra')->default(0)->after('numero_cuotas')
                ->comment('Cuotas/semanas adicionales a partir de la 4ta cuota');
            $table->decimal('porcentaje_interes_extra_semana', 5, 2)->nullable()->after('porcentaje_interes')
                ->comment('NULL = proporcional automático (interés base / 3 por semana)');
            $table->decimal('monto_interes_extra_semanas', 10, 2)->default(0.00)->after('monto_interes')
                ->comment('Interés adicional generado por pasar de 3 cuotas');
        });
    }

    public function down(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            $table->dropColumn([
                'semanas_extra',
                'porcentaje_interes_extra_semana',
                'monto_interes_extra_semanas',
            ]);
        });
    }
};