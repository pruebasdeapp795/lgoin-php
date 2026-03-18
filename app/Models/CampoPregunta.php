<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampoPregunta extends Model
{
    protected $fillable = ['tipo_chequeo_id', 'texto_pregunta', 'orden'];

    public function tipoChequeo()
    {
        return $this->belongsTo(TipoChequeo::class);
    }
}
