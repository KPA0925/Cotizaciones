<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categoria extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function opciones()
    {
        return $this->hasMany(OpcionCategoria::class, 'categoria_id')->orderBy('orden');
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'productos_categorias', 'categoria_id', 'producto_id')
            ->withPivot('orden', 'es_requerida')
            ->withTimestamps();
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function scopeSimples($query)
    {
        return $query->where('tipo', 'simple');
    }

    public function scopeMultiples($query)
    {
        return $query->where('tipo', 'multiple');
    }

    public function esSimple()
    {
        return $this->tipo === 'simple';
    }

    public function esMultiple()
    {
        return $this->tipo === 'multiple';
    }

    public function getOpcionesActivasAttribute()
    {
        return $this->opciones()->where('activo', true)->get();
    }
}