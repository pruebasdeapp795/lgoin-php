@extends('layouts.admin')

@section('title', 'Galería Fotográfica #' . $inspeccion->id)

@section('content')
<div class="max-w-7xl mx-auto py-12 px-6">
    <header class="flex flex-col md:flex-row items-center justify-between mb-12 gap-6 bg-slate-900 text-white p-10 rounded-[40px] shadow-2xl relative overflow-hidden">
        <div class="absolute right-0 top-0 w-64 h-64 bg-rose-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="z-10">
            <h1 class="text-4xl font-black italic tracking-tighter mb-2">Galería Técnica Digital</h1>
            <p class="text-slate-400 font-bold uppercase tracking-[0.2em] text-xs">Inspección de Área: {{ $inspeccion->area->nombre }} | {{ $inspeccion->tipoChequeo->nombre }}</p>
        </div>
        <div class="z-10">
            <span class="bg-rose-600 px-4 py-2 rounded-xl text-xs font-black">REPORTE #{{ $inspeccion->id }}</span>
        </div>
    </header>

    @php $respuestasConFoto = $inspeccion->respuestas->whereNotNull('foto_path'); @endphp
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($respuestasConFoto as $item)
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm group hover:shadow-xl transition-all">
                <div class="h-64 overflow-hidden relative cursor-zoom-in" onclick="window.openLightbox('{{ asset('storage/' . $item->foto_path) }}')">
                    <img src="{{ asset('storage/' . $item->foto_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Evidencia">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white font-black uppercase text-xs">
                        Ver en grande
                    </div>
                </div>
                <div class="p-5">
                    <h4 class="text-[11px] font-black text-slate-800 leading-tight uppercase tracking-tight line-clamp-2 italic mb-2">
                        {{ $item->campoPregunta->texto_pregunta }}
                    </h4>
                    @if($item->observacion)
                        <p class="text-[9px] font-bold text-rose-500 italic bg-rose-50 p-2 rounded-lg">Obs: {{ $item->observacion }}</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-32 text-center bg-slate-50 rounded-[40px] border-2 border-dashed border-slate-200">
                <p class="text-slate-400 font-black uppercase tracking-widest text-sm">No hay evidencias visuales disponibles</p>
            </div>
        @endforelse
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="fixed inset-0 bg-black/95 z-[999] hidden flex items-center justify-center p-8 animate-fadeIn" onclick="this.classList.add('hidden')">
        <button type="button" class="absolute top-8 right-8 text-white">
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
