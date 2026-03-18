<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Inspección Multicapa - BPM!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-4 md:p-8 font-sans leading-relaxed text-slate-900">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <header class="bg-slate-900 p-8 text-white relative">
                <div class="z-10 relative">
                    <h1 class="text-4xl font-black tracking-tight mb-2">Inspección de Área</h1>
                    <p class="text-slate-400 font-medium">Configure el contexto y seleccione múltiples tipos de evaluación simultáneos.</p>
                </div>
                <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-rose-600/20 to-transparent"></div>
            </header>
            
            <div class="p-8">
                @if(session('success'))
                    <div class="bg-emerald-50 border-2 border-emerald-500 text-emerald-800 p-5 rounded-xl mb-8 flex items-center gap-4 animate-bounce">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-bold">{{ session('success') }}</p>
                    </div>
                @endif

                <form action="{{ route('inspecciones.store') }}" method="POST" enctype="multipart/form-data" id="inspeccionForm">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10 pb-8 border-b border-slate-100">
                        <!-- Paso 1: Selección de Área -->
                        <div>
                            <label for="area_id" class="block font-black text-slate-500 uppercase text-xs tracking-widest mb-3">1. Nodo Geográfico / Área</label>
                            <select name="area_id" id="area_id" class="w-full h-14 bg-slate-50 border-2 border-slate-200 rounded-xl px-5 font-bold focus:border-rose-500 focus:bg-white transition-all outline-none" required>
                                <option value="">-- Seleccionar Área --</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Paso 2: Selección Múltiple de Tipos -->
                        <div>
                            <label class="block font-black text-slate-500 uppercase text-xs tracking-widest mb-3">2. Capas de Inspección (Múltiples permitidos)</label>
                            <div id="tipos_container" class="grid grid-cols-1 sm:grid-cols-2 gap-3 min-h-[56px] items-center italic text-slate-400">
                                <span>Seleccione primero un Área...</span>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 3: Preguntas Groups -->
                    <div id="preguntas_wrapper" class="space-y-12">
                        <!-- Inyección de grupos aquí -->
                        <div class="text-center py-20 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                            <div class="text-slate-300 mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <span class="font-bold text-slate-400">Configure el contexto para desbloquear el formulario</span>
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-slate-200 flex justify-end">
                        <button type="submit" id="submitBtn" class="bg-rose-600 text-white font-black px-10 py-5 rounded-2xl shadow-xl shadow-rose-600/30 hover:bg-rose-700 hover:scale-[1.02] transform transition-all active:scale-95 hidden uppercase tracking-widest text-sm">
                            Finalizar y Reportar Hallazgos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const areaSelect = document.getElementById('area_id');
            const tiposContainer = document.getElementById('tipos_container');
            const preguntasWrapper = document.getElementById('preguntas_wrapper');
            const submitBtn = document.getElementById('submitBtn');

            // 1. Carga de Tipos permitidos para el Área (CHECKBOXES)
            areaSelect.addEventListener('change', async function() {
                const areaId = this.value;
                tiposContainer.innerHTML = '';
                preguntasWrapper.innerHTML = '<div class="text-center py-20 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 text-slate-400 font-bold">Cargando contexto del área...</div>';
                submitBtn.classList.add('hidden');
                
                if (!areaId) {
                    tiposContainer.innerHTML = '<span>Seleccione primero un Área...</span>';
                    return;
                }

                try {
                    const response = await fetch(`/api/inspecciones/areas/${areaId}/tipos-chequeo`);
                    const tipos = await response.json();
                    
                    if (tipos.length > 0) {
                        tiposContainer.innerHTML = '';
                        tiposContainer.classList.remove('italic', 'text-slate-400');
                        
                        tipos.forEach(tipo => {
                            const label = document.createElement('label');
                            label.className = "flex items-center gap-3 p-3 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors border border-slate-200 font-bold text-sm text-slate-700";
                            icon = tipo.icono ? `<span class="text-rose-500">▶</span>` : '';
                            label.innerHTML = `
                                <input type="checkbox" name="tipo_chequeo_ids[]" value="${tipo.id}" class="tipo-checkbox w-5 h-5 accent-rose-600 rounded">
                                <span>${tipo.nombre}</span>
                            `;
                            tiposContainer.appendChild(label);
                        });

                        // Event listener para los nuevos checkboxes
                        document.querySelectorAll('.tipo-checkbox').forEach(cb => {
                            cb.addEventListener('change', loadGroupedQuestions);
                        });

                        preguntasWrapper.innerHTML = '<div class="text-center py-20 bg-rose-50 text-rose-500 rounded-2xl border-2 border-dashed border-rose-200 font-bold animate-pulse">Seleccione los tipos de inspección necesarios</div>';

                    } else {
                        tiposContainer.innerHTML = '<span class="text-red-400 font-bold">No existen configuraciones para esta área</span>';
                        preguntasWrapper.innerHTML = '';
                    }
                } catch (error) {
                    console.error("Error:", error);
                }
            });

            // 2. Carga Dinámica de Grupos de Preguntas
            async function loadGroupedQuestions() {
                const checkedBoxes = Array.from(document.querySelectorAll('.tipo-checkbox:checked'));
                const tipoIds = checkedBoxes.map(cb => cb.value);

                if (tipoIds.length === 0) {
                    preguntasWrapper.innerHTML = '<div class="text-center py-20 bg-rose-50 text-rose-500 rounded-2xl border-2 border-dashed border-rose-200 font-bold italic">Seleccione los tipos para activar el reporte</div>';
                    submitBtn.classList.add('hidden');
                    return;
                }

                try {
                    const queryParams = tipoIds.map(id => `tipo_ids[]=${id}`).join('&');
                    const response = await fetch(`/api/inspecciones/tipos-chequeo/preguntas?${queryParams}`);
                    const grupos = await response.json();
                    
                    renderGrupos(grupos);
                    submitBtn.classList.remove('hidden');
                } catch (error) {
                    console.error("Error al agrupar preguntas:", error);
                }
            }

            function renderGrupos(grupos) {
                preguntasWrapper.innerHTML = '';
                
                grupos.forEach(grupo => {
                    const section = document.createElement('section');
                    section.className = "group-section animate-fadeIn";
                    
                    let questionsHtml = `
                        <div class="mb-6 flex items-center gap-3 border-b-2 border-rose-500 pb-3">
                            <span class="bg-rose-600 text-white text-xs font-black px-3 py-1 rounded-full uppercase tracking-tighter">Capa</span>
                            <h3 class="text-2xl font-black text-slate-800">${grupo.nombre}</h3>
                        </div>
                        <div class="space-y-6">
                    `;

                    grupo.campos_pregunta.forEach((pregunta, idx) => {
                        questionsHtml += `
                            <div class="p-6 bg-white border border-slate-200 shadow-sm rounded-2xl relative transition-all duration-300 question-card">
                                <p class="text-lg font-bold text-slate-800 mb-4 flex gap-3">
                                    <span class="text-rose-500 opacity-50 font-black">#${idx + 1}</span>
                                    ${pregunta.texto_pregunta}
                                </p>
                                
                                <div class="grid grid-cols-3 gap-2 sm:gap-4 mb-2">
                                    <label class="flex items-center justify-center gap-2 cursor-pointer bg-slate-50 text-slate-600 p-4 border-2 border-slate-100 rounded-xl hover:bg-emerald-50 hover:border-emerald-500 hover:text-emerald-700 transition font-black">
                                        <input type="radio" name="respuestas[${grupo.id}][${pregunta.id}][valor]" value="SI" class="radio-trigger w-5 h-5 accent-emerald-500" required> 
                                        <span>SI</span>
                                    </label>
                                    <label class="flex items-center justify-center gap-2 cursor-pointer bg-slate-50 text-slate-600 p-4 border-2 border-slate-100 rounded-xl hover:bg-rose-50 hover:border-rose-500 hover:text-rose-700 transition font-black">
                                        <input type="radio" name="respuestas[${grupo.id}][${pregunta.id}][valor]" value="NO" class="radio-trigger w-5 h-5 accent-rose-500" required>
                                        <span>NO</span>
                                    </label>
                                    <label class="flex items-center justify-center gap-2 cursor-pointer bg-slate-50 text-slate-600 p-4 border-2 border-slate-100 rounded-xl hover:bg-indigo-50 hover:border-indigo-500 hover:text-indigo-700 transition font-black">
                                        <input type="radio" name="respuestas[${grupo.id}][${pregunta.id}][valor]" value="NA" class="radio-trigger w-5 h-5 accent-indigo-500" required>
                                        <span>N/A</span>
                                    </label>
                                </div>

                                <!-- Excepción Condicional (SOLO NO) -->
                                <div class="exception-area hidden mt-6 pt-6 border-t border-rose-100 animate-slideDown">
                                    <div class="bg-rose-50 rounded-2xl p-6 space-y-5">
                                        <div class="flex items-center gap-2 text-rose-600 font-black mb-1 italic">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                            REPORTE DE HALLAZGO OBLIGATORIO
                                        </div>
                                        
                                        <!-- 📝 Observación Primero -->
                                        <div>
                                            <label class="block text-slate-700 font-extrabold text-sm mb-2">📝 Análisis del Incumplimiento</label>
                                            <textarea name="respuestas[${grupo.id}][${pregunta.id}][observacion]" rows="2" class="w-full border-2 border-slate-200 rounded-xl p-4 focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 outline-none text-area-input" placeholder="¿Qué se observó específicamente?"></textarea>
                                        </div>

                                        <!-- 📸 Foto Después -->
                                        <div>
                                            <label class="block text-slate-700 font-extrabold text-sm mb-3">📸 Reporte de Evidencia Visual</label>
                                            <div class="space-y-4">
                                                <input type="file" name="respuestas[${grupo.id}][${pregunta.id}][foto]" accept="image/*" class="hidden file-input" onchange="window.previewImage(this)">
                                                
                                                <div class="grid grid-cols-2 gap-3">
                                                    <button type="button" onclick="window.triggerPick(this, 'camera')" class="flex flex-col items-center justify-center gap-2 p-5 bg-rose-600 text-white rounded-2xl hover:bg-rose-700 active:scale-95 transition-all shadow-lg shadow-rose-200">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                        <span class="text-[10px] font-black uppercase tracking-widest">Tomar Foto</span>
                                                    </button>
                                                    <button type="button" onclick="window.triggerPick(this, 'gallery')" class="flex flex-col items-center justify-center gap-2 p-5 bg-white border-2 border-slate-200 text-slate-600 rounded-2xl hover:bg-slate-50 active:scale-95 transition-all shadow-sm">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        <span class="text-[10px] font-black uppercase tracking-widest">Desde Galería</span>
                                                    </button>
                                                </div>

                                                <div class="preview-container hidden border-4 border-white rounded-3xl shadow-xl overflow-hidden group cursor-zoom-in relative animate-fadeIn" onclick="window.openLightbox(this.querySelector('img').src)">
                                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white font-black uppercase text-xs">
                                                        Amplificar imagen
                                                    </div>
                                                    <img src="" class="w-full h-56 object-cover preview-img">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    section.innerHTML = questionsHtml + '</div>';
                    preguntasWrapper.appendChild(section);
                });

                // Listeners para los triggers de NO
                preguntasWrapper.querySelectorAll('.radio-trigger').forEach(radio => {
                    radio.addEventListener('change', function() {
                        const card = this.closest('.question-card');
                        const exception = card.querySelector('.exception-area');
                        const fInput = exception.querySelector('.file-input');
                        const tInput = exception.querySelector('.text-area-input');

                        if (this.value === 'NO') {
                            exception.classList.remove('hidden');
                            card.classList.add('ring-2', 'ring-rose-500', 'bg-rose-50/20');
                            fInput.required = true;
                            tInput.required = true;
                        } else {
                            exception.classList.add('hidden');
                            card.classList.remove('ring-2', 'ring-rose-500', 'bg-rose-50/20');
                            fInput.required = false;
                            tInput.required = false;
                        }
                    });
                });
            }

            window.triggerPick = function(btn, mode) {
                const parent = btn.closest('.space-y-4');
                const input = parent.querySelector('.file-input');
                
                if (mode === 'camera') {
                    input.setAttribute('capture', 'environment');
                } else {
                    input.removeAttribute('capture');
                }
                
                input.click();
            }

            window.previewImage = function(input) {
                const container = input.closest('.space-y-4').querySelector('.preview-container');
                const img = container.querySelector('.preview-img');
                const file = input.files[0];

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                        container.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                } else {
                    container.classList.add('hidden');
                }
            }
        });
    </script>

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
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .animate-fadeIn { animation: fadeIn 0.3s ease-out forwards; }
        .cursor-zoom-in { cursor: zoom-in; }
        /* Existing styles... */
        @keyframes slideDown { from { opacity: 0; max-height: 0; } to { opacity: 1; max-height: 800px; } }
        .animate-slideDown { animation: slideDown 0.5s ease-in-out forwards; overflow: hidden; }
    </style>
</body>
</html>
