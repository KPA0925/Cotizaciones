<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function categorias()
    {
        return $this->belongsToMany(Categoria::class, 'productos_categorias', 'producto_id', 'categoria_id')
            ->withPivot('orden', 'es_requerida')
            ->withTimestamps()
            ->orderByPivot('orden', 'asc');
    }

    public function detallesCotizacion()
    {
        return $this->hasMany(DetalleCotizacion::class, 'producto_id');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function getCategoriasOrdenadasAttribute()
    {
        return $this->categorias()->orderBy('orden')->get();
    }
}