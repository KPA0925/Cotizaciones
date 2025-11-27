<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->string('nombre_cliente');
            $table->string('telefono_cliente')->nullable();
            $table->string('correo_cliente')->nullable();
            $table->text('direccion_cliente')->nullable();
            $table->string('numero_cotizacion')->unique();
            $table->enum('estado', ['borrador', 'completada', 'cancelada'])->default('borrador');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};