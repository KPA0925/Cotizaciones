<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpcionCategoria extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'opciones_categorias';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'activo',
        'orden',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function scopeOrdenadas($query)
    {
        return $query->orderBy('orden', 'asc');
    }

    public function productos()
    {
        return $this->belongsToMany(
            Producto::class,
            'producto_opcion_categoria',
            'opcion_categoria_id',
            'producto_id'
        )
            ->withPivot('categoria_id')
            ->withTimestamps();
    }
}
