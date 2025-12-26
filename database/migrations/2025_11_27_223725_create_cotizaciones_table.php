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
            
            // ESTADOS ACTUALIZADOS
            $table->enum('estado', ['pendiente', 'terminada', 'nunca_se_hizo'])->default('pendiente');
            
            // RENOMBRADO DE observaciones A observaciones_generales
            $table->text('observaciones_generales')->nullable();
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};