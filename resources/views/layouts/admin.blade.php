<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin - BPM!')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="@yield('body-class', 'bg-gray-100 font-sans leading-normal tracking-normal text-slate-800')">
    <!-- Top Nav Standardizado -->
    <nav class="bg-slate-900 border-b border-gray-800 sticky top-0 z-50">
        <div class="max-w-screen-2xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="text-3xl font-black text-rose-500 tracking-tighter italic">BPM!<span class="text-white not-italic">Admin</span></span>
                </a>
                
                <div class="hidden md:flex items-center gap-4 text-sm font-bold uppercase tracking-widest">
                    @auth('admin')
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-rose-500' : 'text-slate-400 hover:text-white' }} transition-colors">Dashboard</a>
                        <a href="{{ route('admin.inspecciones.index') }}" class="{{ request()->routeIs('admin.inspecciones.index') ? 'text-rose-500' : 'text-slate-400 hover:text-white' }} transition-colors">Editor Inspecciones</a>
                    @endauth
                    
                    @auth('user')
                        <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'text-rose-500' : 'text-slate-400 hover:text-white' }} transition-colors">Dashboard</a>
                    @endauth

                    <a href="{{ route('inspecciones.index') }}" class="{{ request()->routeIs('inspecciones.index') ? 'text-rose-500' : 'text-slate-400 hover:text-white' }} transition-colors">Ver Reportes</a>
                </div>
            </div>

            <div class="flex items-center gap-6">
                @auth('admin')
                    <form action="{{ route('logout.admin') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm px-5 py-2 rounded-lg transition-all shadow-md active:scale-95 shadow-rose-900/40">Log Out Admin</button>
                    </form>
                @elseauth('user')
                    <form action="{{ route('logout.user') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm px-5 py-2 rounded-lg transition-all shadow-md active:scale-95 shadow-rose-900/40">Log Out</button>
                    </form>
                @else
                    <a href="/" class="bg-slate-700 hover:bg-slate-600 text-white font-bold text-sm px-5 py-2 rounded-lg transition-all">Regresar Inicio</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="flex flex-col min-h-[calc(100vh-5rem)]">
        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-slate-900 py-12 border-t border-slate-800 px-6 mt-12">
            <div class="max-w-screen-2xl mx-auto flex flex-col md:flex-row items-center justify-between text-slate-500 font-bold text-xs uppercase tracking-widest gap-6">
                <span>&copy; {{ date('Y') }} BPM! - Unified Operations System</span>
            </div>
        </footer>
    </div>
</body>
</html>
