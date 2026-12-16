<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            // Control de Enganche / Renovación
            $table->boolean('es_enganche')->default(false)->comment('1=Renovación de préstamo pendiente');
            $table->foreignId('prestamo_anterior_id')->nullable()->constrained('prestamos')->nullOnDelete();

            // Montos financieros (Bs)
            $table->decimal('monto_capital', 10, 2)->comment('Base sobre la que corre el interés');
            $table->decimal('monto_descontado_deuda', 10, 2)->default(0.00)->comment('Deuda descontada por enganche');
            $table->decimal('monto_entregado', 10, 2)->comment('Efectivo real entregado al cliente');
            $table->decimal('porcentaje_interes', 5, 2);
            $table->decimal('monto_interes', 10, 2);
            $table->decimal('monto_total', 10, 2);
            $table->decimal('saldo_pendiente', 10, 2);

            // Plan de pagos y plazos (Hora boliviana)
            $table->unsignedInteger('numero_cuotas');
            $table->enum('frecuencia_pago', ['diario', 'semanal', 'quincenal', 'mensual'])->default('semanal');
            $table->unsignedInteger('plazo_dias')->default(21)->comment('Días pactados antes de entrar en mora');
            $table->dateTime('fecha_prestamo')->comment('Fecha y hora boliviana');
            $table->date('fecha_vencimiento')->comment('Día límite pactado; al día siguiente corre mora');

            // Configuración y acumulado de Mora
            $table->enum('tipo_mora', ['porcentaje_diario', 'monto_fijo_diario', 'proporcional_interes'])->default('proporcional_interes');
            $table->decimal('valor_mora_diaria', 10, 2)->default(0.00);
            $table->unsignedInteger('dias_mora')->default(0);
            $table->decimal('mora_acumulada', 10, 2)->default(0.00);

            $table->enum('estado', ['activo', 'en_mora', 'pagado', 'renovado', 'anulado'])->default('activo');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['cliente_id', 'estado'], 'idx_prestamos_cliente_estado');
            $table->index('fecha_vencimiento', 'idx_prestamos_vencimiento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};