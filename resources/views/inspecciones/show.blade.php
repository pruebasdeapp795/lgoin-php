@extends('layouts.admin')

@section('title', 'Reporte de Inspección #' . $inspeccion->id . ' - BPM!')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-6">
    <!-- Header Section -->
    <div class="bg-white rounded-[40px] shadow-2xl p-10 border border-slate-100 mb-12 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-48 h-48 bg-slate-600/5 rounded-bl-full pointer-events-none"></div>
        <div class="flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-slate-900 text-white font-black text-xs px-4 py-1.5 rounded-full uppercase tracking-tighter">Reporte ID #{{ $inspeccion->id }}</span>
                    <span class="text-slate-400 font-bold italic text-sm">{{ $inspeccion->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 mb-4 tracking-tighter italic">{{ $inspeccion->tipoChequeo->nombre }}</h1>
                <div class="flex items-center gap-6">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 block">Sede / Área</span>
                        <p class="font-black text-slate-700 text-lg uppercase tracking-tight">{{ $inspeccion->area->nombre }}</p>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-3 gap-4">
                <div class="text-center p-4 bg-emerald-50 rounded-2xl border border-emerald-100 min-w-[100px]">
                    <span class="block text-[8px] font-black text-emerald-600 uppercase mb-1">SI</span>
                    <span class="text-2xl font-black text-slate-900">{{ $inspeccion->respuestas->where('respuesta', 'SI')->count() }}</span>
                </div>
                <div class="text-center p-4 bg-rose-50 rounded-2xl border border-rose-100 min-w-[100px]">
                    <span class="block text-[8px] font-black text-rose-600 uppercase mb-1">NO</span>
                    <span class="text-2xl font-black text-slate-900">{{ $inspeccion->respuestas->where('respuesta', 'NO')->count() }}</span>
                </div>
                <div class="text-center p-4 bg-indigo-50 rounded-2xl border border-indigo-100 min-w-[100px]">
                    <span class="block text-[8px] font-black text-indigo-600 uppercase mb-1">N/A</span>
                    <span class="text-2xl font-black text-slate-900">{{ $inspeccion->respuestas->where('respuesta', 'NA')->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detalle Técnico de Preguntas y Respuestas -->
    <div class="bg-white rounded-[40px] shadow-xl border border-slate-200 overflow-hidden mb-12">
        <header class="bg-slate-50 p-6 border-b border-slate-200">
            <h2 class="text-xl font-black text-slate-800 uppercase tracking-widest flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                Resultados del Cuestionario
            </h2>
        </header>
        <div class="divide-y divide-slate-100">
            @foreach($inspeccion->respuestas as $respuesta)
            <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-6 hover:bg-slate-50/50 transition-colors">
                <div class="flex-1">
                    <p class="text-slate-800 font-bold mb-1">{{ $respuesta->campoPregunta->texto_pregunta }}</p>
                    @if($respuesta->observacion)
                        <p class="text-xs text-rose-500 font-black italic">Observación: {{ $respuesta->observacion }}</p>
                    @endif
                </div>
                
                <div class="flex items-center gap-4">
                    @php
                        $colors = [
                            'SI' => 'bg-emerald-500 text-white',
                            'NO' => 'bg-rose-500 text-white',
                            'NA' => 'bg-slate-400 text-white'
                        ];
                    @endphp
                    <span class="{{ $colors[$respuesta->respuesta] }} px-4 py-1.5 rounded-full text-xs font-black min-w-[50px] text-center">
                        {{ $respuesta->respuesta }}
                    </span>
                    @if($respuesta->foto_path)
                        <button type="button" onclick="window.openLightbox('{{ asset('storage/' . $respuesta->foto_path) }}')" class="w-10 h-10 bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Ver foto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Sección de Galería con QR Específico -->
    <div class="flex flex-col lg:flex-row gap-12 items-start mb-8">
        <div class="flex-1">
            <h2 class="text-3xl font-black text-slate-900 mb-2 border-l-8 border-rose-600 pl-6 uppercase tracking-widest italic">Evidencias Fotográficas</h2>
            <p class="text-slate-400 font-bold mb-8 pl-6">Galería técnica accesible vía QR o navegación directa.</p>
        </div>
        
        <a href="{{ route('inspecciones.galeria', $inspeccion->id) }}" target="_blank" class="group bg-slate-900 p-6 rounded-[32px] border-2 border-slate-900 shadow-[8px_8px_0px_0px_rgba(225,29,72,1)] flex items-center gap-6 hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
            <div class="bg-white p-2 rounded-xl">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode(route('inspecciones.galeria', $inspeccion->id)) }}" class="w-16 h-16" alt="QR Galería">
            </div>
            <div>
                <span class="text-[9px] font-black text-rose-500 uppercase tracking-widest block mb-1 underline">Abrir en nueva pestaña</span>
                <p class="text-xs font-black text-white uppercase leading-tight">ACCESO EXCLUSIVO<br>GALERÍA DIGITAL</p>
            </div>
        </a>
    </div>
    @php $respuestasConFoto = $inspeccion->respuestas->whereNotNull('foto_path'); @endphp
    
    

    <!-- Lightbox Modal para el Reporte -->
    <div id="lightbox" class="fixed inset-0 bg-black/95 z-[999] hidden flex items-center justify-center p-4 md:p-12 animate-fadeIn" onclick="this.classList.add('hidden')">
        <button type="button" class="absolute top-8 right-8 text-white hover:rotate-90 transition-transform">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <img id="lightbox-img" src="" class="max-w-full max-h-full rounded-2xl shadow-2xl transition-transform duration-500 scale-95" onclick="event.stopPropagation()">
    </div>

    <script>
        window.openLightbox = function(src) {
            const lb = document.getElementById('lightbox');
            const img = document.getElementById('lightbox-img');
            img.src = src;
            lb.classList.remove('hidden');
            setTimeout(() => img.classList.remove('scale-95'), 10);
        }
    </script>

    <style>
        .animate-fadeIn { animation: fadeIn 0.3s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .cursor-zoom-in { cursor: zoom-in; }
    </style>
</div>
@endsection
