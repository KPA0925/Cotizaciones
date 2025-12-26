<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Cotizacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cotizaciones';

    protected $fillable = [
        'usuario_id',
        'nombre_cliente',
        'telefono_cliente',
        'correo_cliente',
        'direccion_cliente',
        'numero_cotizacion',
        'estado',
        'observaciones_generales',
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

    /**
     * Genera un número de cotización único por día
     * Formato: COT-YYYYMMDD-XXXX
     * Ejemplo: COT-20251222-0001, COT-20251222-0002
     */
    public static function generarNumeroCotizacion(): string
    {
        $hoy = now()->format('Ymd');
        $prefijo = "COT-{$hoy}-";

        $ultimaCotizacion = self::withTrashed()
            ->where('numero_cotizacion', 'LIKE', "{$prefijo}%")
            ->orderByRaw("CAST(SUBSTRING(numero_cotizacion FROM 14) AS INTEGER) DESC")
            ->first();

        if ($ultimaCotizacion) {
            $numeroActual = (int) substr($ultimaCotizacion->numero_cotizacion, -4);
            $nuevoNumero = $numeroActual + 1;
        } else {
            $nuevoNumero = 1;
        }

        return sprintf('%s%04d', $prefijo, $nuevoNumero);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($cotizacion) {
            // Solo generar si no viene el número
            if (empty($cotizacion->numero_cotizacion)) {
                $cotizacion->numero_cotizacion = self::generarNumeroCotizacion();
            }
        });
    }
}
