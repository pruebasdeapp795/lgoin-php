@extends('layouts.admin')

@section('title', 'Historial de Inspecciones - BPM!')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-6">
    <header class="mb-12">
        <h1 class="text-5xl font-black text-slate-900 tracking-tight leading-none mb-4">Registro de Inspecciones</h1>
        <p class="text-slate-500 font-bold text-lg uppercase tracking-widest text-xs">Historial cronológico de hallazgos y cumplimientos.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($inspecciones as $inspeccion)
            <div class="bg-white rounded-[32px] border border-slate-200 shadow-sm hover:shadow-xl transition-all group overflow-hidden flex flex-col h-full">
                <div class="p-8 flex-1">
                    <div class="flex justify-between items-start mb-6">
                        <span class="bg-slate-100 text-slate-500 font-black text-[10px] px-3 py-1 rounded-full uppercase tracking-tighter">#{{ $inspeccion->id }}</span>
                        <span class="text-slate-300 font-bold text-xs">{{ $inspeccion->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    
                    <h3 class="text-2xl font-black text-slate-900 mb-2 leading-tight">{{ $inspeccion->tipoChequeo->nombre }}</h3>
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 bg-rose-50 text-rose-600 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                        </div>
                        <span class="font-black text-slate-700 uppercase tracking-widest text-[10px]">{{ $inspeccion->area->nombre }}</span>
                    </div>

                    <div class="space-y-3">
                        @php $hallazgos = $inspeccion->respuestas->where('respuesta', 'NO')->count(); @endphp
                        <div class="flex items-center justify-between text-xs font-bold p-3 bg-slate-50 rounded-xl">
                            <span class="text-slate-400 uppercase tracking-widest">Total Reactivos</span>
                            <span class="text-slate-900">{{ $inspeccion->respuestas->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold p-3 rounded-xl {{ $hallazgos > 0 ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                            <span class="uppercase tracking-widest">Hallazgos (NO)</span>
                            <span class="font-black">{{ $hallazgos }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('inspecciones.show', $inspeccion->id) }}" class="bg-slate-900 text-white p-6 font-black text-center uppercase tracking-[0.2em] text-xs hover:bg-rose-600 transition-colors">
                    Ver Reporte Detallado
                </a>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-slate-100 rounded-[40px] border-2 border-dashed border-slate-200">
                <p class="text-slate-400 font-black uppercase tracking-widest">No hay inspecciones registradas aún</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
