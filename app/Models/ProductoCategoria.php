<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductoCategoria extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'productos_categorias';

    protected $fillable = [
        'producto_id',
        'categoria_id',
        'orden',
        'es_requerida',
    ];

    protected $casts = [
        'es_requerida' => 'boolean',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function scopeRequeridas($query)
    {
        return $query->where('es_requerida', true);
    }

    public function scopeOrdenadas($query)
    {
        return $query->orderBy('orden', 'asc');
    }
}