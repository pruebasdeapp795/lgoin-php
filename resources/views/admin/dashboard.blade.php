@extends('layouts.admin')

@section('title', 'Dashboard Administrador - BPM!')

@section('content')
<div class="max-w-screen-2xl mx-auto w-full py-12 px-6">
    <header class="flex flex-col lg:flex-row lg:items-end justify-between mb-12 gap-6">
        <div>
            <h1 class="text-5xl font-black text-slate-900 tracking-tight leading-[0.9]">Gestión de Operaciones</h1>
        </div>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <!-- Matriz -->
        <a href="{{ route('admin.inspecciones.index', ['tab' => 'matrix']) }}" class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all border border-slate-200 flex flex-col justify-between h-64 transform hover:scale-[1.02]">
            <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-slate-900 group-hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-black text-slate-900 mb-1">Matriz de Control</h3>
                <p class="text-slate-400 text-xs font-bold leading-tight">Vincular áreas y tipos de inspección masivamente.</p>
            </div>
        </a>

        <!-- Áreas -->
        <a href="{{ route('admin.inspecciones.index', ['tab' => 'areas']) }}" class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all border border-slate-200 flex flex-col justify-between h-64 transform hover:scale-[1.02]">
            <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-rose-600 group-hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-black text-slate-900 mb-1">Gestionar Áreas</h3>
                <p class="text-slate-400 text-xs font-bold leading-tight">Alta de nuevos nodos físicos y operativos.</p>
            </div>
        </a>

        <!-- Tipos -->
        <a href="{{ route('admin.inspecciones.index', ['tab' => 'tipos']) }}" class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all border border-slate-200 flex flex-col justify-between h-64 transform hover:scale-[1.02]">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343" />
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-black text-slate-900 mb-1">Tipos de Inspección</h3>
                <p class="text-slate-400 text-xs font-bold leading-tight">Definición de categorías y capas lógicas.</p>
            </div>
        </a>

        <!-- Preguntas -->
        <a href="{{ route('admin.inspecciones.index', ['tab' => 'preguntas']) }}" class="group bg-slate-900 p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all border border-slate-800 flex flex-col justify-between h-64 transform hover:scale-[1.02]">
            <div class="w-12 h-12 bg-emerald-500 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-emerald-400 transition-all text-slate-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-black text-white mb-1">Editor Cuestionarios</h3>
                <p class="text-slate-500 text-xs font-bold leading-tight">Configuración de bancos de preguntas dinámicas.</p>
            </div>
        </a>
    </div>
</div>
@endsection