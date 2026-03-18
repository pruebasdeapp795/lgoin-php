<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Inspeccion;
use App\Models\InspeccionRespuesta;
use App\Models\TipoChequeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InspeccionController extends Controller
{
    public function create()
    {
        $areas = Area::all();
        return view('inspecciones.create', compact('areas'));
    }

    public function getTiposChequeo(Area $area)
    {
        return response()->json($area->tipoChequeos);
    }

    public function getPreguntas(Request $request)
    {
        $tipoIds = $request->input('tipo_ids', []);
        
        if (empty($tipoIds)) {
            return response()->json([]);
        }

        // Obtener preguntas de todos los tipos seleccionados agrupadas por tipo
        $tiposConPreguntas = TipoChequeo::with(['camposPregunta' => function($q) {
            $q->orderBy('orden');
        }])->whereIn('id', $tipoIds)->get();

        return response()->json($tiposConPreguntas);
    }

    public function index()
    {
        $inspecciones = Inspeccion::with(['area', 'tipoChequeo', 'respuestas'])->latest()->get();
        return view('inspecciones.index', compact('inspecciones'));
    }

    public function show(Inspeccion $inspeccion)
    {
        $inspeccion->load(['area', 'tipoChequeo', 'respuestas.campoPregunta']);
        return view('inspecciones.show', compact('inspeccion'));
    }

    public function galeria(Inspeccion $inspeccion)
    {
        $inspeccion->load(['area', 'tipoChequeo', 'respuestas.campoPregunta']);
        return view('inspecciones.galeria', compact('inspeccion'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_id' => 'required|exists:areas,id',
            'tipo_chequeo_ids' => 'required|array',
            'tipo_chequeo_ids.*' => 'exists:tipo_chequeos,id',
            'respuestas' => 'required|array',
        ]);

        $userId = auth()->id() ?? auth('user')->id() ?? auth('admin')->id() ?? 1;

        $idsCreados = [];
        DB::transaction(function() use ($validated, $userId, $request, &$idsCreados) {
            foreach ($validated['tipo_chequeo_ids'] as $tipoId) {
                $inspeccion = Inspeccion::create([
                    'area_id' => $validated['area_id'],
                    'tipo_chequeo_id' => $tipoId,
                    'user_id' => $userId,
                ]);

                $idsCreados[] = $inspeccion->id;

                $respuestasTipo = $request->input("respuestas.$tipoId", []);
                foreach ($respuestasTipo as $preguntaId => $data) {
                    $fotoPath = null;
                    if ($request->hasFile("respuestas.$tipoId.$preguntaId.foto")) {
                        $fotoPath = $request->file("respuestas.$tipoId.$preguntaId.foto")->store('inspecciones', 'public');
                    }

                    InspeccionRespuesta::create([
                        'inspeccion_id' => $inspeccion->id,
                        'campo_pregunta_id' => $preguntaId,
                        'respuesta' => $data['valor'],
                        'foto_path' => $fotoPath,
                        'observacion' => $data['observacion'] ?? null,
                    ]);
                }
            }
        });

        $idsString = implode(', ', $idsCreados);
        // Redirigir al inicio (Landing) según el requerimiento
        return redirect('/')->with('success', "Inspección completada con éxito. Reportes generados: #$idsString. Puede consultarlos en el historial.");
    }
}
