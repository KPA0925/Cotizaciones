<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo_principal')->nullable();;
            $table->string('titulo_principal2')->nullable();
            $table->string('titulo_principal3')->nullable();
            $table->string('titulo_principal4')->nullable();
            $table->string('titulo_principal5')->nullable();

            $table->string('descripcion')->nullable();
            $table->string('descripcion2')->nullable();
            $table->string('descripcion3')->nullable();
            $table->string('descripcion4')->nullable();
            $table->string('descripcion5')->nullable();

            $table->string('nit_empresa')->nullable();
            $table->string('numero_empresa')->nullable();
            $table->string('correo_empresa')->nullable();

            $table->string('logo_empresa')->nullable();
            $table->string('pagina_web')->nullable();

            $table->string('instagram_empresa')->nullable();
            $table->string('facebook_empresa')->nullable();
            $table->string('tiktok_empresa')->nullable();

            $table->string('representante_1')->nullable();
            $table->string('representante_2')->nullable();
            $table->string('representante_3')->nullable();
            $table->string('representante_4')->nullable();
            $table->string('representante_5')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
