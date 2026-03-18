<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspeccionRespuesta extends Model
{
    protected $fillable = [
        'inspeccion_id', 
        'campo_pregunta_id', 
        'respuesta', 
        'foto_path', 
        'observacion'
    ];

    public function inspeccion()
    {
        return $this->belongsTo(Inspeccion::class);
    }

    public function campoPregunta()
    {
        return $this->belongsTo(CampoPregunta::class);
    }
}
