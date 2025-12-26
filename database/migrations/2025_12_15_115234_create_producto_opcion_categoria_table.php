<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('producto_opcion_categoria', function (Blueprint $table) {
            $table->id();

            $table->foreignId('producto_id')
                ->constrained('productos')
                ->cascadeOnDelete();

            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->cascadeOnDelete();

            $table->foreignId('opcion_categoria_id')
                ->constrained('opciones_categorias')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'producto_id',
                'categoria_id',
                'opcion_categoria_id'
            ], 'producto_opcion_categoria_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_opcion_categoria');
    }
};
