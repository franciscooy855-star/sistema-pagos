<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('ci', 30)->unique()->comment('Carnet de identidad');
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('telefono', 30)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('referencia', 255)->nullable()->comment('Referencia de domicilio o garante');
            $table->boolean('estado')->default(true)->comment('1=Activo, 0=Desactivado');
            $table->text('observaciones')->nullable();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['nombres', 'apellidos'], 'idx_clientes_nombre');
            $table->index('estado', 'idx_clientes_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};