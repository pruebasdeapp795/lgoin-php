@extends('layouts.admin')

@section('title', 'Configuración de Inspecciones - BPM! Admin')

@section('body-class', 'bg-slate-50 font-sans leading-relaxed text-slate-900')

@section('content')
<div class="max-w-7xl mx-auto p-4 md:p-8" x-data="{ tab: new URLSearchParams(window.location.search).get('tab') || 'matrix' }">
    <header class="mb-10">
        <div class="flex items-center gap-4 mb-2">
            <span class="bg-rose-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Config Manager</span>
            <h2 class="text-4xl font-black text-slate-900 tracking-tighter italic">Panel de Gestión Dinámica</h2>
        </div>
        <p class="text-slate-500 font-bold">Arquitectura de datos y lógica de inspecciones en tiempo real.</p>
    </header>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-6 rounded-xl font-bold mb-10 shadow-sm flex items-center gap-4 animate-pulse">
            <div class="bg-emerald-500 text-white p-2 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            {{ session('success') }}
        </div>
    @endif

    <!-- Navegación de Pestañas Estilo Moderno -->
    <div class="flex flex-wrap gap-2 mb-8 bg-slate-200/50 p-2 rounded-2xl w-fit">
        <button @click="tab = 'matrix'" :class="tab === 'matrix' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest transition-all transition-duration-300">
            1. Matriz de Control
        </button>
        <button @click="tab = 'areas'" :class="tab === 'areas' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest transition-all transition-duration-300">
            2. Gestionar Áreas
        </button>
        <button @click="tab = 'tipos'" :class="tab === 'tipos' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest transition-all transition-duration-300">
            3. Tipos de Inspección
        </button>
        <button @click="tab = 'preguntas'" :class="tab === 'preguntas' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-6 py-3 rounded-xl font-black text-xs uppercase tracking-widest transition-all transition-duration-300">
            4. Editor de Cuestionarios
        </button>
    </div>

    <!-- Contenido Dinámico -->
    <div class="space-y-8 min-h-[600px]">
        
        <!-- Tab: Matriz de Control (Index Principal) -->
        <div x-show="tab === 'matrix'" x-transition:enter="transition ease-out duration-300 transform opacity-0 scale-95" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
                <header class="bg-slate-900 p-8 text-white">
                    <h3 class="text-2xl font-black mb-1">Matriz de Áreas y Acoplamientos</h3>
                    <p class="text-slate-400 font-medium text-sm">Controle qué tipos de inspección están activos por cada nodo operativo.</p>
                </header>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 border-b border-slate-100">
                                <th class="p-6 text-xs font-black uppercase tracking-widest">Identificador / Nombre</th>
                                <th class="p-6 text-xs font-black uppercase tracking-widest text-center">Capas de Inspección Vinculadas</th>
                                <th class="p-6 text-xs font-black uppercase tracking-widest text-right">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($areas as $area)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="p-6">
                                    <div class="flex flex-col">
                                        <span class="bg-slate-100 text-slate-500 px-2 py-1 rounded-md text-[10px] font-black uppercase w-fit mb-2 tracking-tighter">{{ $area->codigo }}</span>
                                        <span class="text-xl font-black text-slate-900">{{ $area->nombre }}</span>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <form action="{{ route('admin.inspecciones.area.sync', $area->id) }}" method="POST" id="sync-form-{{ $area->id }}">
                                        @csrf
                                        <div class="flex flex-wrap gap-2 justify-center max-w-2xl mx-auto">
                                            @foreach($tipos as $tipo)
                                            <label class="inline-flex items-center gap-2 text-[10px] font-black px-4 py-2 rounded-xl border-2 transition-all cursor-pointer {{ $area->tipoChequeos->contains($tipo->id) ? 'bg-rose-600 border-rose-600 text-white shadow-lg shadow-rose-200' : 'bg-white border-slate-100 text-slate-300 hover:border-slate-200' }}">
                                                <input type="checkbox" name="tipo_chequeo_ids[]" value="{{ $tipo->id }}" class="hidden" 
                                                    {{ $area->tipoChequeos->contains($tipo->id) ? 'checked' : '' }}
                                                    onchange="document.getElementById('sync-form-{{ $area->id }}').submit()">
                                                {{ $tipo->nombre }}
                                            </label>
                                            @endforeach
                                        </div>
                                    </form>
                                </td>
                                <td class="p-6 text-right">
                                    <div class="flex flex-col items-end gap-1">
                                        <span class="text-[10px] font-black text-emerald-500 bg-emerald-50 px-3 py-1 rounded-full uppercase">Sincronizado</span>
                                        <span class="text-[9px] font-bold text-slate-300 italic uppercase">Guardado automático</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab: Gestión de Áreas -->
        <div x-show="tab === 'areas'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="max-w-4xl mx-auto">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-10">
                <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center mb-6 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3 class="text-3xl font-black mb-2 text-slate-900 tracking-tight text-rose-600">Registro de Áreas Operativas</h3>
                <p class="text-slate-500 font-bold mb-10 border-b border-slate-100 pb-6">Defina nuevos nodos geográficos o físicos para las inspecciones.</p>

                <form action="{{ route('admin.inspecciones.area.store') }}" method="POST" class="space-y-8">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Nombre Descriptivo</label>
                            <input type="text" name="nombre" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 font-bold text-lg focus:border-rose-500 focus:bg-white transition-all outline-none placeholder-slate-300" placeholder="Ej: Planta de Inyección 2" required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Código Identificador (ID)</label>
                            <input type="text" name="codigo" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl px-6 py-4 font-bold text-lg focus:border-rose-500 focus:bg-white transition-all outline-none placeholder-slate-300" placeholder="Ej: PI-02" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Pre-Configuración de Inspecciones</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-slate-50 p-6 rounded-3xl border-2 border-dashed border-slate-200">
                            @foreach($tipos as $tipo)
                            <label class="flex items-center gap-3 p-4 bg-white rounded-2xl cursor-pointer hover:shadow-md transition-all border border-slate-100">
                                <input type="checkbox" name="tipo_chequeo_ids[]" value="{{ $tipo->id }}" class="w-5 h-5 accent-rose-600 rounded border-2">
                                <span class="text-xs font-black text-slate-700 uppercase tracking-tighter">{{ $tipo->nombre }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <button class="w-full bg-slate-900 hover:bg-rose-600 text-white font-black py-6 rounded-2xl shadow-xl transition-all active:scale-[0.98] uppercase tracking-[0.2em] text-sm">Dar de Alta Nueva Área</button>
                </form>
            </div>
        </div>

        <!-- Tab: Tipos de Inspección -->
        <div x-show="tab === 'tipos'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 -translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="max-w-4xl mx-auto">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-10 overflow-hidden relative">
                <div class="absolute right-0 top-0 w-32 h-32 bg-blue-600/5 rounded-bl-full"></div>
                
                <h3 class="text-3xl font-black mb-8 text-slate-900 flex items-center gap-4">
                    <span class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                    </span>
                    Categorías de Inspección
                </h3>

                <form action="{{ route('admin.inspecciones.tipo.store') }}" method="POST" class="bg-blue-50/50 p-8 rounded-3xl border border-blue-100 mb-10 flex flex-col md:flex-row gap-4">
                    @csrf
                    <input type="text" name="nombre" class="flex-grow bg-white border-2 border-slate-100 rounded-2xl px-6 py-4 font-black text-slate-800 focus:border-blue-500 outline-none shadow-sm" placeholder="Nombre Ej: Calidad, ISO 9001, Seguridad..." required>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white font-black px-10 py-4 rounded-2xl transition-all active:scale-95 uppercase text-xs tracking-widest shadow-lg shadow-blue-200">Definir Capa</button>
                </form>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($tipos as $tipo)
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between group">
                        <span class="font-black text-slate-800 uppercase tracking-tighter text-sm">{{ $tipo->nombre }}</span>
                        
                        <form action="{{ route('admin.inspecciones.tipo.destroy', $tipo->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este tipo de inspección? Se perderán las preguntas asociadas.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-300 hover:text-rose-500 transition-all opacity-0 group-hover:opacity-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tab: Editor de Cuestionarios -->
        <div x-show="tab === 'preguntas'" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100">
            <div class="bg-slate-900 rounded-[40px] shadow-2xl p-12 text-white relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-80 h-80 bg-emerald-500/10 rounded-full"></div>
                <div class="absolute -left-20 -bottom-20 w-60 h-60 bg-rose-500/10 rounded-full"></div>

                <div class="relative z-10 flex flex-col lg:flex-row gap-16">
                    <div class="lg:w-1/2">
                        <h3 class="text-4xl font-black mb-4 tracking-tighter italic">Carga de Instrumentos</h3>
                        <p class="text-slate-400 font-bold mb-10 leading-relaxed uppercase text-xs tracking-widest">Alimentación del banco de hallazgos dinámicos.</p>

                        <form action="{{ route('admin.inspecciones.pregunta.store') }}" method="POST" class="space-y-8">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-black text-emerald-500 uppercase tracking-[0.3em] mb-4">Paso 1: Destino del dato</label>
                                <select name="tipo_chequeo_id" class="w-full bg-slate-800/80 border-2 border-slate-700 rounded-2xl px-6 py-5 font-black text-white focus:border-emerald-500 transition-all outline-none appearance-none cursor-pointer" required>
                                    <option value="">-- Vincular a Tipo de Inspección --</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-black text-emerald-500 uppercase tracking-[0.3em] mb-4">Paso 2: Constructo de la Pregunta</label>
                                <textarea name="texto_pregunta" rows="4" class="w-full bg-slate-800/80 border-2 border-slate-700 rounded-3xl px-6 py-5 font-black text-white focus:border-emerald-500 transition-all outline-none placeholder-slate-600 text-lg" placeholder="¿Se encuentra el área libre de obstáculos?" required></textarea>
                            </div>

                            <input type="hidden" name="orden" value="0">
                            
                            <button class="w-full bg-emerald-500 hover:bg-emerald-400 text-slate-900 font-black py-6 rounded-3xl shadow-xl shadow-emerald-500/20 transition-all active:scale-95 uppercase tracking-widest text-xs">Publicar Pregunta en el Banco</button>
                        </form>
                    </div>

                    <div class="lg:w-1/2 bg-slate-800/50 backdrop-blur-md rounded-[32px] p-8 border border-white/5">
                        <h4 class="text-slate-500 font-black uppercase text-[10px] tracking-widest mb-6">Banco de Preguntas Vigente</h4>
                        <div class="space-y-6 max-h-[500px] overflow-y-auto pr-4 custom-scrollbar">
                            @foreach($tipos as $tipo)
                                <div class="mb-8 last:mb-0">
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-emerald-500 text-[10px] font-black uppercase tracking-widest">{{ $tipo->nombre }}</h5>
                                        <span class="text-[9px] text-slate-500 font-black bg-slate-900 border border-slate-700 px-2 py-0.5 rounded-full">{{ $tipo->camposPregunta->count() }} ítems</span>
                                    </div>
                                    
                                    <div class="space-y-2">
                                        @forelse($tipo->camposPregunta as $p)
                                        <div class="group/item flex items-start gap-3 bg-white/5 p-4 rounded-2xl text-xs font-bold border border-white/5 hover:bg-white/10 transition-all">
                                            <span class="text-slate-500 font-black">#{{ $p->orden ?: ($loop->index + 1) }}</span>
                                            <div class="flex-1 text-slate-300 leading-snug">{{ $p->texto_pregunta }}</div>
                                            
                                            <form action="{{ route('admin.inspecciones.pregunta.destroy', $p->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta pregunta?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-500 hover:text-rose-500 hover:bg-rose-500/10 rounded-lg transition-all opacity-0 group-hover/item:opacity-100">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                        @empty
                                        <p class="text-[10px] text-slate-600 italic font-black text-center py-4">Sin preguntas configuradas</p>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #475569; }
</style>
@endsection


