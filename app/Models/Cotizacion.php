<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones';

    protected $fillable = [
        'usuario_id',
        'nombre_cliente',
        'telefono_cliente',
        'correo_cliente',
        'direccion_cliente',
        'numero_cotizacion',
        'estado',
        'observaciones',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCotizacion::class, 'cotizacion_id');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'cotizacion_id')->whereNull('detalle_cotizacion_id');
    }

    public function todasLasFotos()
    {
        return $this->hasMany(Foto::class, 'cotizacion_id');
    }

    public function scopeBorradores($query)
    {
        return $query->where('estado', 'borrador');
    }

    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completada');
    }

    public function scopeCanceladas($query)
    {
        return $query->where('estado', 'cancelada');
    }

    public function esBorrador()
    {
        return $this->estado === 'borrador';
    }

    public function estaCompletada()
    {
        return $this->estado === 'completada';
    }

    public function estaCancelada()
    {
        return $this->estado === 'cancelada';
    }

    public static function generarNumeroCotizacion()
    {
        $year = date('Y');
        $lastCotizacion = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastCotizacion) {
            $lastNumber = (int) substr($lastCotizacion->numero_cotizacion, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'COT-' . $year . '-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($cotizacion) {
            if (empty($cotizacion->numero_cotizacion)) {
                $cotizacion->numero_cotizacion = self::generarNumeroCotizacion();
            }
        });
    }
}