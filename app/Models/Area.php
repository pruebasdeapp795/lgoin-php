<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['nombre', 'codigo'];

    public function tipoChequeos()
    {
        return $this->belongsToMany(TipoChequeo::class);
    }
}
