<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = [
        'titulo_principal',
        'titulo_principal2',
        'titulo_principal3',
        'titulo_principal4',
        'titulo_principal5',
        'descripcion',
        'descripcion2',
        'descripcion3',
        'descripcion4',
        'descripcion5',
        'nit_empresa',
        'numero_empresa',
        'correo_empresa',
        'logo_empresa',
        'pagina_web',
        'instagram_empresa',
        'facebook_empresa',
        'tiktok_empresa',
        'representante_1',
        'representante_2',
        'representante_3',
        'representante_4',
        'representante_5',
    ];
}
