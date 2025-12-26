<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

class Foto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fotos';

    protected $fillable = [
        'detalle_cotizacion_id',
        'cotizacion_id',
        'ruta',
        'descripcion',
        'tipo',
    ];

    public function detalleCotizacion()
    {
        return $this->belongsTo(DetalleCotizacion::class, 'detalle_cotizacion_id');
    }

    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id');
    }

    public function scopeEspacio($query)
    {
        return $query->where('tipo', 'espacio');
    }

    public function scopeDetalle($query)
    {
        return $query->where('tipo', 'detalle');
    }

    public function esFotoEspacio()
    {
        return $this->tipo === 'espacio';
    }

    public function esFotoDetalle()
    {
        return $this->tipo === 'detalle';
    }

    public function getUrlAttribute()
    {
        return Storage::url($this->ruta);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($foto) {
            if (Storage::exists($foto->ruta)) {
                Storage::delete($foto->ruta);
            }
        });
    }
}