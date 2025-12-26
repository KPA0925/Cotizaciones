<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetalleCotizacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'detalles_cotizacion';

    protected $fillable = [
        'cotizacion_id',
        'producto_id',
        'cantidad',
        'medidas',
        'ubicacion',
        'opciones_seleccionadas',
        'observaciones',
    ];

    protected $casts = [
        'medidas' => 'array',
        'opciones_seleccionadas' => 'array',
    ];

    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'detalle_cotizacion_id');
    }

    public function getMedidasFormateadasAttribute()
    {
        if (!$this->medidas) {
            return null;
        }

        $ancho = $this->medidas['ancho'] ?? 0;
        $alto = $this->medidas['alto'] ?? 0;
        $unidad = $this->medidas['unidad'] ?? 'cm';

        return "{$ancho} x {$alto} {$unidad}";
    }

    public function getOpcionesTextoAttribute()
    {
        if (!$this->opciones_seleccionadas) {
            return '';
        }

        $opciones = [];
        foreach ($this->opciones_seleccionadas as $key => $value) {
            $opciones[] = "{$key}: {$value}";
        }

        return implode(', ', $opciones);
    }
}