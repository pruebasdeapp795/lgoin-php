<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspeccion extends Model
{
    protected $fillable = ['area_id', 'tipo_chequeo_id', 'user_id'];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function tipoChequeo()
    {
        return $this->belongsTo(TipoChequeo::class);
    }

    public function respuestas()
    {
        return $this->hasMany(InspeccionRespuesta::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
