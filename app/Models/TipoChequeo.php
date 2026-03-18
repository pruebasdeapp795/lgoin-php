<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoChequeo extends Model
{
    protected $fillable = ['nombre', 'icono'];

    public function areas()
    {
        return $this->belongsToMany(Area::class);
    }

    public function camposPregunta()
    {
        return $this->hasMany(CampoPregunta::class);
    }
}
