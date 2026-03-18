<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\TipoChequeo;
use App\Models\CampoPregunta;
use Illuminate\Http\Request;

class ConfigInspeccionController extends Controller
{
    public function index()
    {
        $areas = Area::with('tipoChequeos')->get();
        $tipos = TipoChequeo::with('camposPregunta')->get();
        return view('admin.inspecciones.index', compact('areas', 'tipos'));
    }

    // Áreas
    public function storeArea(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:areas,codigo',
            'tipo_chequeo_ids' => 'nullable|array',
            'tipo_chequeo_ids.*' => 'exists:tipo_chequeos,id',
        ]);

        $area = Area::create([
            'nombre' => $validated['nombre'],
            'codigo' => $validated['codigo']
        ]);

        if (isset($validated['tipo_chequeo_ids'])) {
            $area->tipoChequeos()->sync($validated['tipo_chequeo_ids']);
        }

        return back()->with('success', 'Área creada y vinculada correctamente.');
    }

    // Tipos de Chequeo
    public function storeTipo(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'icono' => 'nullable|string',
        ]);

        TipoChequeo::create($validated);

        return back()->with('success', 'Tipo de Inspección creado.');
    }

    // Preguntas
    public function storePregunta(Request $request)
    {
        $validated = $request->validate([
            'tipo_chequeo_id' => 'required|exists:tipo_chequeos,id',
            'texto_pregunta' => 'required|string',
            'orden' => 'required|integer',
        ]);

        CampoPregunta::create($validated);

        return back()->with('success', 'Pregunta agregada al cuestionario.');
    }

    // Sincronización masiva de áreas
    public function syncArea(Request $request, Area $area)
    {
        $area->tipoChequeos()->sync($request->input('tipo_chequeo_ids', []));
        return back()->with('success', 'Acoplamiento de área actualizado.');
    }

    // ELIMINACIÓN
    public function destroyPregunta(CampoPregunta $pregunta)
    {
        $pregunta->delete();
        return back()->with('success', 'Pregunta eliminada correctamente.');
    }

    public function destroyArea(Area $area)
    {
        $area->delete();
        return back()->with('success', 'Área eliminada.');
    }

    public function destroyTipo(TipoChequeo $tipo)
    {
        $tipo->delete();
        return back()->with('success', 'Tipo de inspección eliminado.');
    }
}
