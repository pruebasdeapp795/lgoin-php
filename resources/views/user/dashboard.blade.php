<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Usuario - BPM!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans leading-normal tracking-normal">
    <!-- Navbar / Header -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-blue-600">BPM! <small class="text-xs text-gray-400">Inspecciones</small></span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700">Dashboard Usuario</span>
                    <form action="{{ route('logout.user') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-semibold transition">Cerrar Sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <header class="mb-10 text-center">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Panel de Control Principal</h1>
            <p class="mt-4 text-xl text-gray-500">Bienvenido al sistema de reporte dinámico de inspecciones.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Card Nueva Inspección -->
            <a href="{{ route('inspecciones.create') }}" class="group relative bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 overflow-hidden transform hover:-translate-y-2">
                <div class="p-8">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Nueva Inspección</h3>
                    <p class="text-gray-600">Ejecutar un nuevo reporte de inspección con preguntas dinámicas según el área seleccionada.</p>
                </div>
                <div class="absolute bottom-0 left-0 w-full h-1.5 bg-blue-600"></div>
            </a>

            <!-- Card Placeholder Reportes -->
            <div class="opacity-75 group relative bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden grayscale">
                <div class="p-8">
                    <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-400 mb-2 font-mono">KPIs & Métricas</h3>
                    <p class="text-gray-400 italic">Próximamente: Análisis en tiempo real de los hallazgos reportados.</p>
                </div>
            </div>

            <!-- Card Guía de Usuario -->
            <div class="opacity-75 group relative bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Ayuda y Soporte</h3>
                    <p class="text-gray-600 italic">Manual de usuario para el reporte correcto de evidencias fotográficas.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-8 mt-12 text-center text-gray-400 text-sm">
        &copy; 2026 BPM! - Gestión Ágil de Inspecciones.
    </footer>
</body>
</html>