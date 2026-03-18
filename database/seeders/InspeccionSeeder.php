<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\TipoChequeo;
use App\Models\CampoPregunta;

class InspeccionSeeder extends Seeder
{
    public function run(): void
    {
        $areaPlanta = Area::create(['nombre' => 'Planta de Producción', 'codigo' => 'P-01']);
        $areaBodega = Area::create(['nombre' => 'Bodega Principal', 'codigo' => 'B-01']);

        $tipoOrd = TipoChequeo::create(['nombre' => 'Orden y Aseo', 'icono' => 'broom']);
        $tipoSST = TipoChequeo::create(['nombre' => 'SST y Seguridad', 'icono' => 'hard-hat']);

        // Acople Dinámico
        $areaPlanta->tipoChequeos()->attach($tipoSST);
        
        $areaBodega->tipoChequeos()->attach($tipoOrd);
        $areaBodega->tipoChequeos()->attach($tipoSST);

        // Preguntas para Orden y Aseo
        CampoPregunta::create(['tipo_chequeo_id' => $tipoOrd->id, 'texto_pregunta' => '¿Los pasillos principales y rutas de evacuación están libres de obstáculos?', 'orden' => 1]);
        CampoPregunta::create(['tipo_chequeo_id' => $tipoOrd->id, 'texto_pregunta' => '¿Están adecuadamente demarcadas las zonas de almacenamiento temporal?', 'orden' => 2]);
        CampoPregunta::create(['tipo_chequeo_id' => $tipoOrd->id, 'texto_pregunta' => '¿Los contenedores de residuos están clasificados según la norma?', 'orden' => 3]);

        // Preguntas para SST
        CampoPregunta::create(['tipo_chequeo_id' => $tipoSST->id, 'texto_pregunta' => '¿Todo el personal operativo está utilizando su dotación y EPP (botas, gafas, casco)?', 'orden' => 1]);
        CampoPregunta::create(['tipo_chequeo_id' => $tipoSST->id, 'texto_pregunta' => '¿Los extintores y botiquines se encuentran con inspección al día y señalizados?', 'orden' => 2]);
    }
}
