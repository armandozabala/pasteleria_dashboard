<x-app-layout>
    <x-slot name="title">Nueva Receta</x-slot>

    <div class="w-full flex justify-center">
    <div x-data="recetaFormWizard({{ Js::from($ingredientes) }}, {{ Js::from($materiales) }}, {{ $overhead }}, {{ $costoHoraCocina }}, {{ Js::from($preparaciones) }})"
         class="w-full mx-auto"
         style="max-width: 56rem;">
        {{-- Header con Steps --}}
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('recetas.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
                <h1 class="text-2xl font-display font-bold text-pastry-dark">Nueva Receta</h1>
            </div>
            
            {{-- Step Indicators con línea conectora --}}
            <div class="relative">
                {{-- Línea de fondo --}}
                <div class="absolute top-5 left-0 right-0 h-0.5 bg-cream-300"></div>
                {{-- Línea de progreso --}}
                <div class="absolute top-5 left-0 h-0.5 bg-gradient-to-r from-brand-500 to-brand-600 transition-all duration-500 ease-out rounded-full"
                     :style="'width: ' + ((currentStep - 1) / 3 * 100) + '%'"></div>
                
                {{-- Steps --}}
                <div class="relative flex justify-between">
                    <template x-for="(step, index) in steps" :key="index">
                        <div class="flex flex-col items-center cursor-pointer group" @click="goToStep(index + 1)">
                            {{-- Círculo del paso --}}
                            <div class="relative">
                                {{-- Anillo exterior animado --}}
                                <div class="absolute -inset-1 rounded-full transition-all duration-300"
                                     :class="currentStep === index + 1 ? 'bg-brand-200 animate-pulse' : ''"></div>
                                {{-- Círculo principal --}}
                                <div class="relative w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300 shadow-sm"
                                     :class="currentStep === index + 1 
                                        ? 'bg-gradient-to-br from-brand-500 to-brand-700 text-white ring-4 ring-brand-100' 
                                        : (currentStep > index + 1 
                                            ? 'bg-gradient-to-br from-green-500 to-green-600 text-white' 
                                            : 'bg-white text-gray-400 border-2 border-cream-300 group-hover:border-brand-300 group-hover:text-brand-500')">
                                    <template x-if="currentStep > index + 1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </template>
                                    <span x-show="currentStep <= index + 1" x-text="index + 1"></span>
                                </div>
                            </div>
                            {{-- Etiqueta --}}
                            <span class="text-xs mt-3 text-center font-medium transition-all duration-300 max-w-[80px] leading-tight"
                                  :class="currentStep === index + 1 
                                    ? 'text-brand-700 font-semibold' 
                                    : (currentStep > index + 1 ? 'text-green-600' : 'text-gray-400 group-hover:text-gray-600')"
                                  x-text="step"></span>
                        </div>
                    </template>
            </div>
        </div>
    </div>
    
        {{-- Content --}}
    <form action="{{ route('recetas.store') }}" method="POST" enctype="multipart/form-data"
              @submit.prevent="submitForm($event)">
        @csrf
        
            <div>
                {{-- Step 1: Información Básica --}}
                <div x-show="currentStep === 1" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-x-8" 
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-8">
                    <div class="card card-body space-y-5">
                        <h3 class="font-semibold text-pastry-dark text-lg border-b border-cream-200 pb-3">Información básica</h3>

                    <div>
                        <label class="form-label">Imagen</label>
                        <div class="space-y-3">
                            <div x-show="imagePreview" class="relative">
                                <img :src="imagePreview" class="w-full h-64 sm:h-72 object-cover rounded-xl border-2 border-cream-200">
                                <button type="button" @click="removeImage()" class="absolute top-2 right-2 p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <label x-show="!imagePreview" class="flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-cream-300 rounded-xl cursor-pointer hover:bg-cream-50 hover:border-brand-400 transition-all">
                                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm text-gray-500">Click para subir imagen</span>
                                <span class="text-xs text-gray-400 mt-1">PNG, JPG hasta 5MB</span>
                                <input type="file" name="imagen" accept="image/*" class="hidden" @change="previewImage($event)" x-ref="imageInput">
                            </label>
                        </div>
                    </div>
                    
                    <div>
                            <label class="form-label">Nombre de la receta *</label>
                            <input type="text" name="nombre" x-model="formData.nombre" class="form-input" placeholder="Ej: Torta de chocolate" required>
                    </div>
                    
                    <div>
                        <label class="form-label">Descripción</label>
                            <textarea name="descripcion" x-model="formData.descripcion" rows="3" class="form-input" placeholder="Describe brevemente tu receta..."></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Tiempo preparación (min)</label>
                                <input type="number" name="tiempo_preparacion" x-model="formData.tiempo_preparacion" min="0" class="form-input" placeholder="30">
                        </div>
                        <div>
                            <label class="form-label">Tiempo total (min)</label>
                                <input type="number" name="tiempo_total" x-model="formData.tiempo_total" min="0" class="form-input" placeholder="60">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Rendimiento *</label>
                                <input type="number" name="rendimiento_cantidad" x-model="formData.rendimiento_cantidad" min="1" step="0.1" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Unidad *</label>
                                <select name="rendimiento_unidad" x-model="formData.rendimiento_unidad" class="form-select" required>
                                <option value="unidad">Unidad(es)</option>
                                <option value="porcion">Porción(es)</option>
                                <option value="kg">Kilogramo(s)</option>
                            </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Step 2: Ingredientes --}}
                <div x-show="currentStep === 2" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-x-8" 
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-8">
                <div class="card card-body">
                        <h3 class="font-semibold text-pastry-dark text-lg border-b border-cream-200 pb-3 mb-4">Ingredientes</h3>
                    
                    <div class="space-y-3">
                        <template x-for="(item, index) in selectedIngredientes" :key="index">
                                <div class="p-4 bg-cream-50 rounded-xl border border-cream-200">
                                    <div class="flex justify-between items-start mb-3">
                                        <span class="text-xs font-medium text-gray-500">Ingrediente #<span x-text="index + 1"></span></span>
                                        <button type="button" @click="removeIngrediente(index)" class="p-1 text-red-500 hover:bg-red-100 rounded transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="space-y-3">
                                        <div>
                                    <label class="form-label text-xs">Ingrediente</label>
                                    <div class="relative"
                                         x-data="{ open: false, search: '' }"
                                         x-init="search = item.ingrediente_id ? (ingredientes.find(i => i.id == item.ingrediente_id)?.nombre ?? '') : ''"
                                         @click.outside="open = false">
                                        <div class="relative">
                                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                            <input type="text"
                                                   x-model="search"
                                                   @focus="open = true"
                                                   @input="open = true"
                                                   placeholder="Buscar ingrediente..."
                                                   class="form-input pl-9 pr-8"
                                                   autocomplete="off">
                                            <button type="button" @click="open = !open" class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-gray-600">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <div x-show="open" x-cloak
                                             class="absolute z-50 w-full mt-1 bg-white border border-cream-200 rounded-xl shadow-xl max-h-64 overflow-y-auto">
                                            <template x-for="ing in ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase()))" :key="ing.id">
                                                <button type="button"
                                                        @click="item.ingrediente_id = ing.id; updateUnidades(index); search = ing.nombre; open = false"
                                                        :class="item.ingrediente_id == ing.id ? 'bg-fuchsia-50 border-l-4 border-fuchsia-400' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                                        class="w-full text-left px-3 py-2.5 border-b border-gray-100 last:border-0 transition-colors">
                                                    <div class="flex items-start justify-between gap-3">
                                                        {{-- Iniciales + info --}}
                                                        <div class="flex items-start gap-2.5 min-w-0">
                                                            <div class="w-8 h-8 rounded-lg bg-fuchsia-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                                                <span class="text-xs font-bold text-fuchsia-700"
                                                                      x-text="ing.nombre.substring(0,2).toUpperCase()"></span>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="font-semibold text-sm text-gray-800 leading-tight" x-text="ing.nombre"></p>
                                                                <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                                                                    <template x-if="ing.marca">
                                                                        <span class="inline-flex items-center gap-1 text-xs text-fuchsia-600">
                                                                            <span>🏷</span>
                                                                            <span x-text="ing.marca"></span>
                                                                        </span>
                                                                    </template>
                                                                    <template x-if="ing.lugar_compra">
                                                                        <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                                                            <span>📍</span>
                                                                            <span x-text="ing.lugar_compra"></span>
                                                                        </span>
                                                                    </template>
                                                                    <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                                                                        <span>⚖️</span>
                                                                        <span x-text="ing.unidad_base"></span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        {{-- Costo --}}
                                                        <div class="flex-shrink-0 text-right">
                                                            <span class="text-sm font-bold text-green-600" x-text="'$' + parseFloat(ing.costo_base).toLocaleString('es-CO', {minimumFractionDigits:2, maximumFractionDigits:2})"></span>
                                                            <p class="text-xs text-gray-400" x-text="'/' + ing.unidad_base"></p>
                                                        </div>
                                                    </div>
                                                </button>
                                            </template>
                                            <div x-show="ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase())).length === 0"
                                                 class="px-4 py-4 text-sm text-gray-400 text-center">
                                                Sin resultados para "<span x-text="search"></span>"
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                    <label class="form-label text-xs">Cantidad</label>
                                    <input type="number" x-model="item.cantidad" step="0.01" min="0" class="form-input">
                                </div>
                                            <div>
                                    <label class="form-label text-xs">Unidad</label>
                                    <select x-model="item.unidad" class="form-select">
                                        <template x-for="u in item.unidades" :key="u">
                                            <option :value="u" x-text="u"></option>
                                        </template>
                                    </select>
                                </div>
                                        </div>
                                    </div>
                            </div>
                        </template>
                    </div>
                    
                    <button type="button" @click="addIngrediente()" class="btn btn-secondary mt-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar Ingrediente
                    </button>
                    
                    <input type="hidden" name="ingredientes_data" :value="JSON.stringify(selectedIngredientes)">

                    {{-- Preparaciones Base --}}
                    <div class="mt-5" x-show="preparaciones.length > 0">
                        {{-- Divider --}}
                        <div class="flex items-center gap-3 mb-4">
                            <div class="flex-1 h-px bg-violet-200"></div>
                            <span class="flex items-center gap-1.5 px-3 py-1 bg-violet-600 text-white text-xs font-bold rounded-full tracking-wide shadow-sm">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                PREP
                            </span>
                            <div class="flex-1 h-px bg-violet-200"></div>
                        </div>
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-700 leading-tight">Preparaciones Base</p>
                                <p class="text-xs text-gray-400 mt-0.5">Cremas, rellenos u otras bases por lote</p>
                            </div>
                            <span x-show="selectedPreparaciones.length > 0"
                                  class="text-xs font-semibold text-violet-700 bg-violet-50 border border-violet-200 px-2.5 py-1 rounded-full"
                                  x-text="'Total: $' + formatMoney(calcularCostoTotalPreparaciones())"></span>
                        </div>

                        <div class="space-y-2">
                            <template x-for="(item, index) in selectedPreparaciones" :key="index">
                                <div class="rounded-xl border border-violet-200 bg-white overflow-hidden shadow-sm">

                                    {{-- Fila principal: selector + botón eliminar --}}
                                    <div class="flex items-center gap-3 px-3 py-2.5 bg-gradient-to-r from-violet-50 to-white border-b border-violet-100">
                                        <span class="text-xs font-bold text-violet-400 w-5 text-center flex-shrink-0"
                                              x-text="index + 1"></span>
                                        <select x-model="item.preparacion_id"
                                                @change="onPreparacionChange(index)"
                                                class="flex-1 text-sm border-0 bg-transparent text-pastry-dark font-medium focus:ring-0 focus:outline-none cursor-pointer py-0">
                                            <option value="">— Seleccioná una preparación —</option>
                                            <template x-for="prep in preparaciones" :key="prep.id">
                                                <option :value="prep.id" x-text="prep.nombre"></option>
                                            </template>
                                        </select>
                                        <button type="button" @click="removePreparacion(index)"
                                                class="flex-shrink-0 w-6 h-6 flex items-center justify-center text-gray-300 hover:text-red-400 hover:bg-red-50 rounded-full transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>

                                    {{-- Detalle: stats + cantidad (solo cuando hay preparación seleccionada) --}}
                                    <template x-if="item.preparacion_id">
                                        <div class="px-3 py-2.5 flex items-center gap-3 flex-wrap">
                                            {{-- Badges de info --}}
                                            <div class="flex items-center gap-1.5 flex-wrap flex-1">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded-md">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                                                    <span x-text="parseFloat(getPreparacion(item.preparacion_id)?.rendimiento_cantidad) + getPreparacion(item.preparacion_id)?.rendimiento_unidad"></span>
                                                </span>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-700 text-xs rounded-md font-medium">
                                                    <span x-text="'$' + formatMoney(getPreparacion(item.preparacion_id)?.costo_total)"></span>
                                                </span>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-violet-50 text-violet-700 text-xs rounded-md font-medium">
                                                    <span x-text="'$' + formatMoney(getPreparacion(item.preparacion_id)?.costo_por_unidad)"></span>
                                                    /<span x-text="getPreparacion(item.preparacion_id)?.rendimiento_unidad"></span>
                                                </span>
                                            </div>

                                            {{-- Input cantidad + unidad --}}
                                            <div class="flex items-center gap-2 flex-shrink-0">
                                                <input type="number" x-model="item.cantidad" step="0.001" min="0"
                                                       class="form-input w-24 text-sm text-center"
                                                       placeholder="0">
                                                <select x-model="item.unidad" class="form-select w-24 text-sm">
                                                    <template x-for="u in getUnidadesCompatibles(getPreparacion(item.preparacion_id)?.rendimiento_unidad)" :key="u">
                                                        <option :value="u" x-text="u"></option>
                                                    </template>
                                                </select>
                                            </div>
                                        </div>
                                    </template>

                                    {{-- Barra de costo (solo cuando hay cantidad) --}}
                                    <template x-if="item.preparacion_id && item.cantidad > 0">
                                        <div class="px-3 py-1.5 bg-violet-50 border-t border-violet-100 flex items-center justify-between">
                                            <span class="text-xs text-gray-400"
                                                  x-text="getPorcentajeLote(index) + '% del lote'"></span>
                                            <span class="text-xs font-semibold text-violet-700"
                                                  x-text="'$' + formatMoney(calcularCostoPreparacion(index))"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <button type="button" @click="addPreparacion()"
                                class="mt-3 flex items-center gap-1.5 text-sm text-violet-600 hover:text-violet-800 font-medium py-1.5 px-3 rounded-lg hover:bg-violet-50 transition-colors border border-dashed border-violet-300 hover:border-violet-400 w-full justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Agregar preparación
                        </button>

                        <input type="hidden" name="preparaciones_data" :value="JSON.stringify(selectedPreparaciones)">
                    </div>
                    </div>
                </div>
                
                {{-- Step 3: Procedimiento --}}
                <div x-show="currentStep === 3" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-x-8" 
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-8">
                <div class="card card-body">
                        <div class="flex items-center justify-between border-b border-cream-200 pb-3 mb-4">
                            <h3 class="font-semibold text-pastry-dark text-lg">Procedimiento</h3>
                            <span class="text-xs text-gray-400">Arrastra o usa las flechas para reordenar</span>
                        </div>
                    
                        <div class="space-y-4">
                        <template x-for="(paso, index) in pasos" :key="index">
                                <div class="p-4 bg-cream-50 rounded-xl border border-cream-200 transition-all duration-150"
                                     draggable="true"
                                     @dragstart="onPasoDragStart(index, $event)"
                                     @dragover.prevent="onPasoDragOver(index)"
                                     @dragleave="if (dragOverPasoIndex === index) dragOverPasoIndex = null"
                                     @drop.prevent="onPasoDrop(index)"
                                     @dragend="onPasoDragEnd()"
                                     :class="{
                                         'opacity-50': draggedPasoIndex === index,
                                         'ring-2 ring-brand-400 bg-brand-50/50': dragOverPasoIndex === index && draggedPasoIndex !== index
                                     }">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-2.5">
                                            <span class="cursor-grab active:cursor-grabbing text-gray-400 hover:text-brand-600 p-1" title="Arrastrar para reordenar">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M7 4a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM7 13a1.5 1.5 0 110 3 1.5 1.5 0 010-3zm6 0a1.5 1.5 0 110 3 1.5 1.5 0 010-3z"/>
                                                </svg>
                                            </span>
                                            <div class="w-8 h-8 bg-brand-600 text-white rounded-full flex items-center justify-center flex-shrink-0 font-semibold text-sm" x-text="index + 1"></div>
                                            <span class="text-sm font-medium text-pastry-dark">Paso <span x-text="index + 1"></span></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="movePaso(index, index - 1)" :disabled="index === 0"
                                                    class="p-1 text-gray-400 hover:text-brand-600 hover:bg-brand-50 rounded disabled:opacity-30 disabled:pointer-events-none transition-colors"
                                                    title="Subir paso">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                                </svg>
                                            </button>
                                            <button type="button" @click="movePaso(index, index + 1)" :disabled="index === pasos.length - 1"
                                                    class="p-1 text-gray-400 hover:text-brand-600 hover:bg-brand-50 rounded disabled:opacity-30 disabled:pointer-events-none transition-colors"
                                                    title="Bajar paso">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </button>
                                            <button type="button" @click="removePaso(index)" class="p-1 text-red-500 hover:bg-red-100 rounded transition-colors" title="Eliminar paso">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        <textarea x-model="paso.descripcion" rows="3" class="form-input" placeholder="Describe este paso..."></textarea>
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <input type="number" x-model="paso.tiempo_estimado" class="form-input w-20 py-1.5 text-sm" placeholder="Min">
                                            <span class="text-xs text-gray-500">minutos (opcional)</span>
                                        </div>
                                    </div>
                            </div>
                        </template>
                    </div>
                    
                        <button type="button" @click="addPaso()" class="btn btn-secondary mt-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar Paso
                    </button>
                    
                    <input type="hidden" name="pasos_data" :value="JSON.stringify(pasos)">
                </div>
            </div>
            
                {{-- Step 4: Costos y Precios --}}
                <div x-show="currentStep === 4" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-x-8" 
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-8">
                    <div class="space-y-5">
                        
                        {{-- Materiales de Empaque --}}
                        <div class="card card-body">
                            <div class="flex items-center justify-between border-b border-cream-200 pb-3 mb-4">
                                <h3 class="font-semibold text-pastry-dark text-lg flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    Materiales de Empaque
                                </h3>
                                <span x-show="calcularCostoMateriales() > 0" class="text-sm font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
                                    $<span x-text="formatMoney(calcularCostoMateriales())"></span>
                                </span>
                            </div>
                            
                            <template x-if="materiales.length === 0">
                                <div class="text-center py-8 bg-cream-50 rounded-xl border-2 border-dashed border-cream-300">
                                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <p class="text-gray-500 mb-2">No tienes materiales registrados</p>
                                    <a href="{{ route('materiales.create') }}" class="text-brand-600 hover:underline text-sm font-medium">
                                        Crear primer material →
                                    </a>
                                </div>
                            </template>
                            
                            <template x-if="materiales.length > 0">
                                <div class="space-y-4">
                                    {{-- Selección rápida de materiales --}}
                                    <div>
                                        <p class="text-xs text-gray-500 mb-2 font-medium">Click para agregar:</p>
                                        <div class="flex flex-wrap gap-2">
                                            <template x-for="mat in materiales" :key="mat.id">
                                                <button type="button" 
                                                        @click="quickAddMaterial(mat.id)"
                                                        :class="isMaterialSelected(mat.id) ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-700 border-gray-200 hover:border-blue-400 hover:bg-blue-50'"
                                                        class="px-3 py-1.5 text-sm rounded-full border transition-all flex items-center gap-1.5">
                                                    <span x-text="mat.nombre"></span>
                                                    <span class="text-xs opacity-70" x-text="'$' + formatMoney(mat.costo)"></span>
                                                    <template x-if="isMaterialSelected(mat.id)">
                                                        <span class="bg-white/30 text-xs px-1.5 rounded-full" x-text="getMaterialCantidad(mat.id)"></span>
                                                    </template>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                    
                                    {{-- Lista de materiales seleccionados --}}
                                    <template x-if="selectedMateriales.filter(m => m.material_id).length > 0">
                                        <div class="space-y-2 pt-3 border-t border-cream-200">
                                            <p class="text-xs text-gray-500 font-medium">Materiales seleccionados:</p>
                                            <template x-for="(item, index) in selectedMateriales" :key="index">
                                                <div x-show="item.material_id" class="flex items-center gap-3 p-3 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl border border-blue-200">
                                                    {{-- Info del material --}}
                                                    <div class="flex-1 min-w-0">
                                                        <p class="font-medium text-gray-800 text-sm truncate" x-text="getMaterialNombre(item.material_id)"></p>
                                                        <p class="text-xs text-gray-500" x-text="'$' + formatMoney(getMaterialCosto(item.material_id)) + ' c/u'"></p>
                                                    </div>
                                                    
                                                    {{-- Control de cantidad --}}
                                                    <div class="flex items-center gap-1 bg-white rounded-lg border border-blue-200 p-1">
                                                        <button type="button" 
                                                                @click="item.cantidad = Math.max(1, (parseInt(item.cantidad) || 1) - 1)"
                                                                class="w-7 h-7 flex items-center justify-center text-blue-600 hover:bg-blue-100 rounded transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                            </svg>
                                                        </button>
                                                        <input type="number" 
                                                               x-model="item.cantidad" 
                                                               min="1" 
                                                               class="w-12 text-center font-semibold text-gray-800 border-0 focus:ring-0 p-0 text-sm bg-transparent">
                                                        <button type="button" 
                                                                @click="item.cantidad = (parseInt(item.cantidad) || 1) + 1"
                                                                class="w-7 h-7 flex items-center justify-center text-blue-600 hover:bg-blue-100 rounded transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    
                                                    {{-- Subtotal --}}
                                                    <div class="text-right w-24">
                                                        <p class="font-bold text-blue-700 text-sm">$<span x-text="formatMoney(calcularSubtotalMaterial(index))"></span></p>
                                                    </div>
                                                    
                                                    {{-- Eliminar --}}
                                                    <button type="button" 
                                                            @click="removeMaterial(index)" 
                                                            class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                    
                                    {{-- Estado vacío --}}
                                    <template x-if="selectedMateriales.filter(m => m.material_id).length === 0">
                                        <div class="text-center py-4 text-gray-400 text-sm">
                                            <p>Selecciona los materiales que necesitas arriba</p>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            
                            <input type="hidden" name="materiales_data" :value="JSON.stringify(selectedMateriales.filter(m => m.material_id))">
                        </div>
                        
                        {{-- Resumen de Costos Calculados --}}
                        <div class="card overflow-hidden">
                            <div class="bg-gradient-to-r from-pastry-dark to-pastry-dark/90 px-5 py-4">
                                <h3 class="font-semibold text-white text-lg flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    Cálculo de Costos
                                </h3>
                            </div>
                            <div class="p-5 space-y-3">
                                {{-- Costo de ingredientes --}}
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-gray-600 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                        </svg>
                                        Costo de ingredientes
                                    </span>
                                    <span class="font-semibold text-gray-800 tabular-nums">$<span x-text="formatMoney(calcularCostoIngredientes())"></span></span>
                                </div>
                                
                                {{-- Costo de materiales --}}
                                <div class="flex items-center justify-between py-2" x-show="calcularCostoMateriales() > 0">
                                    <span class="text-gray-600 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                        Materiales de empaque
                                    </span>
                                    <span class="font-semibold text-blue-600 tabular-nums">$<span x-text="formatMoney(calcularCostoMateriales())"></span></span>
                                </div>
                                
                                {{-- Mano de obra --}}
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-gray-600 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Mano de obra
                                    </span>
                                    <div class="relative w-40">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">$</span>
                                        <input type="hidden" name="costo_mano_obra" :value="formData.costo_mano_obra">
                                        <input type="text"
                                               :value="formData.costo_mano_obra ? formatMiles(formData.costo_mano_obra) : ''"
                                               @input="formData.costo_mano_obra = parseMiles($event.target.value)"
                                               class="w-full pl-7 pr-3 py-2 text-right font-mono font-semibold text-gray-800 rounded-lg border border-cream-300 focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/20 text-sm"
                                               placeholder="0"
                                               inputmode="numeric">
                                    </div>
                                </div>
                                
                                {{-- Servicios (calculado automáticamente) --}}
                                <div class="py-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                            Servicios (luz, gas, etc.)
                                        </span>
                                        <div class="relative w-40">
                                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">$</span>
                                            <input type="hidden" name="costo_servicios" :value="formData.costo_servicios">
                                            <input type="text"
                                                   :value="formData.costo_servicios ? formatMiles(formData.costo_servicios) : ''"
                                                   @input="formData.costo_servicios = parseMiles($event.target.value); serviciosManual = true"
                                                   class="w-full pl-7 pr-3 py-2 text-right font-mono font-semibold text-gray-800 rounded-lg border border-cream-300 focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/20 text-sm"
                                                   :class="!serviciosManual && costoHoraCocina > 0 ? 'bg-yellow-50 border-yellow-300' : ''"
                                                   placeholder="0"
                                                   inputmode="numeric">
                                        </div>
                                    </div>
                                    @if($costoHoraCocina > 0)
                                    <div class="mt-2 flex items-center justify-between text-xs" x-show="formData.tiempo_total > 0">
                                        <span class="text-yellow-600 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span x-text="'Calculado: ' + formData.tiempo_total + ' min × ${{ number_format($costoHoraCocina, 0) }}/hora'"></span>
                                        </span>
                                        <button type="button" 
                                                x-show="serviciosManual"
                                                @click="serviciosManual = false; calcularServiciosAuto()"
                                                class="text-yellow-600 hover:text-yellow-700 underline">
                                            Usar auto
                                        </button>
                                    </div>
                                    @else
                                    <div class="mt-2 text-xs text-amber-600 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        <a href="{{ route('empresa') }}" class="hover:underline">Configura el costo/hora en Mi Empresa →</a>
                                    </div>
                                    @endif
                                </div>
                                
                                {{-- Otros costos --}}
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-gray-600 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        Otros costos
                                    </span>
                                    <div class="relative w-40">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">$</span>
                                        <input type="hidden" name="costo_otros" :value="formData.costo_otros">
                                        <input type="text"
                                               :value="formData.costo_otros ? formatMiles(formData.costo_otros) : ''"
                                               @input="formData.costo_otros = parseMiles($event.target.value)"
                                               class="w-full pl-7 pr-3 py-2 text-right font-mono font-semibold text-gray-800 rounded-lg border border-cream-300 focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500/20 text-sm"
                                               placeholder="0"
                                               inputmode="numeric">
                                    </div>
                                </div>
                                
                                {{-- Línea divisora --}}
                                <div class="border-t-2 border-dashed border-cream-300 my-2"></div>
                                
                                {{-- Subtotal de producción --}}
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-gray-600 font-medium">Subtotal producción</span>
                                    <span class="font-semibold text-gray-800 tabular-nums">$<span x-text="formatMoney(calcularCostoTotal())"></span></span>
                                </div>
                                
                                {{-- Overhead de Gastos Fijos --}}
                                @if($overhead > 0)
                                <div class="flex items-center justify-between py-2 bg-emerald-50 -mx-5 px-5 rounded-lg">
                                    <span class="text-emerald-700 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        <span>
                                            Overhead (gastos fijos)
                                            <span class="text-xs text-emerald-600 block">${{ number_format($totalGastosFijos, 0) }} ÷ {{ $productosEstimados }} productos</span>
                                        </span>
                                    </span>
                                    <span class="font-semibold text-emerald-700 tabular-nums">+${{ number_format($overhead, 0) }}</span>
                                </div>
                                @else
                                <div class="flex items-center justify-between py-2 bg-amber-50 -mx-5 px-5 rounded-lg">
                                    <span class="text-amber-700 flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        Sin gastos fijos registrados
                                    </span>
                                    <a href="{{ route('gastos-fijos.create') }}" class="text-xs text-amber-700 underline hover:no-underline">Agregar →</a>
                                </div>
                                @endif
                                
                                {{-- Costo Total Real --}}
                                <div class="flex items-center justify-between py-3 -mx-5 px-5 mt-2" style="background-color:#a855f7;border-left:4px solid #7c3aed;box-shadow:3px 3px 0 rgba(0,0,0,0.2);">
                                    <span class="font-semibold text-white flex items-center gap-2 text-sm tracking-wide">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        COSTO TOTAL REAL
                                    </span>
                                    <span class="font-bold text-white text-xl tabular-nums">$<span x-text="formatMoney(calcularCostoTotalConOverhead())"></span></span>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Precio de Venta --}}
                        <div class="card card-body">
                            <h3 class="font-semibold text-pastry-dark text-lg border-b border-cream-200 pb-3 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Precio de Venta
                            </h3>
                            
                            {{-- Calculadora de margen --}}
                            <div class="mb-5 p-4 border-l-2 border-brand-300" style="background-color:#fce8f3;background-image:repeating-linear-gradient(-45deg,rgba(200,100,150,0.02) 0px,rgba(200,100,150,0.02) 1px,transparent 1px,transparent 8px);">
                                <label class="form-label text-xs text-gray-500 mb-2">Atajo — aplicar margen</label>
                                <div class="grid grid-cols-4 gap-2">
                                    <button type="button" @click="margenSeleccionado = 20; formData.precio_venta = calcularPrecioSugerido(20)" :class="margenSeleccionado == 20 ? 'bg-rose-500 text-white shadow-[2px_2px_0_rgba(0,0,0,0.2)]' : 'bg-white border border-rose-200 text-rose-600 hover:bg-rose-50'" class="py-2.5 text-sm font-bold transition-colors">20%</button>
                                    <button type="button" @click="margenSeleccionado = 30; formData.precio_venta = calcularPrecioSugerido(30)" :class="margenSeleccionado == 30 ? 'bg-amber-500 text-white shadow-[2px_2px_0_rgba(0,0,0,0.2)]' : 'bg-white border border-amber-200 text-amber-600 hover:bg-amber-50'" class="py-2.5 text-sm font-bold transition-colors">30% ★</button>
                                    <button type="button" @click="margenSeleccionado = 40; formData.precio_venta = calcularPrecioSugerido(40)" :class="margenSeleccionado == 40 ? 'bg-sky-500 text-white shadow-[2px_2px_0_rgba(0,0,0,0.2)]' : 'bg-white border border-sky-200 text-sky-600 hover:bg-sky-50'" class="py-2.5 text-sm font-bold transition-colors">40%</button>
                                    <button type="button" @click="margenSeleccionado = 50; formData.precio_venta = calcularPrecioSugerido(50)" :class="margenSeleccionado == 50 ? 'bg-emerald-500 text-white shadow-[2px_2px_0_rgba(0,0,0,0.2)]' : 'bg-white border border-emerald-200 text-emerald-600 hover:bg-emerald-50'" class="py-2.5 text-sm font-bold transition-colors">50%</button>
                                </div>
                                <input type="hidden" name="margen_objetivo" :value="margenSeleccionado">
                                <p class="text-xs text-gray-400 mt-2">★ mínimo recomendado</p>
                            </div>

                            <div>
                                <label class="form-label">¿A cuánto quieres vender esta receta? *</label>
                                <div class="relative">
                                    <span class="absolute left-2 top-1/2 -translate-y-1/2 text-fuchsia-600 text-lg font-bold pointer-events-none">$</span>
                                    <input type="hidden" name="precio_venta" :value="formData.precio_venta">
                                    <input type="text"
                                           :value="formData.precio_venta ? formatMiles(formData.precio_venta) : ''"
                                           @input="formData.precio_venta = parseMiles($event.target.value)"
                                           class="form-input pl-7 pr-4 py-3 text-right text-2xl font-bold text-fuchsia-700"
                                           placeholder="0"
                                           inputmode="numeric"
                                           required>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Los puntos se agregan solos como separadores de miles</p>
                            </div>
                        </div>
                        
                        {{-- Análisis de Ganancia --}}
                        <div class="mt-5 border-l-4" :class="calcularGanancia() >= 0 ? 'border-green-500' : 'border-red-500'">

                            {{-- Barra resumen Ganancia / Margen --}}
                            <div class="flex items-stretch divide-x"
                                 :class="calcularGanancia() >= 0 ? 'bg-green-50 divide-green-200' : 'bg-red-50 divide-red-200'">
                                <div class="flex-1 px-4 py-4">
                                    <p class="text-xs font-medium mb-1" :class="calcularGanancia() >= 0 ? 'text-green-600' : 'text-red-500'">Ganancia</p>
                                    <p class="text-2xl font-bold tabular-nums"
                                       :class="calcularGanancia() >= 0 ? 'text-green-700' : 'text-red-600'"
                                       x-text="(calcularGanancia() >= 0 ? '+$' : '-$') + formatMoney(Math.abs(calcularGanancia()))"></p>
                                </div>
                                <div class="px-4 py-4 w-36">
                                    <p class="text-xs font-medium mb-1" :class="calcularMargen() >= 0 ? 'text-green-600' : 'text-red-500'">Margen</p>
                                    <p class="text-2xl font-bold tabular-nums"
                                       :class="calcularMargen() >= 0 ? 'text-green-700' : 'text-red-600'"
                                       x-text="(calcularMargen() >= 0 ? '+' : '') + calcularMargen().toFixed(1) + '%'"></p>
                                </div>
                                <div class="px-4 py-4 flex items-center justify-center"
                                     :class="calcularMargen() >= 30 ? 'bg-green-100' : (calcularMargen() >= 15 ? 'bg-yellow-50' : 'bg-red-100')">
                                    <template x-if="calcularMargen() >= 30">
                                        <div class="text-center">
                                            <svg class="w-6 h-6 text-green-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <p class="text-[10px] text-green-600 mt-0.5 font-medium">Bien</p>
                                        </div>
                                    </template>
                                    <template x-if="calcularMargen() >= 15 && calcularMargen() < 30">
                                        <div class="text-center">
                                            <svg class="w-6 h-6 text-amber-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            <p class="text-[10px] text-amber-600 mt-0.5 font-medium">Bajo</p>
                                        </div>
                                    </template>
                                    <template x-if="calcularMargen() < 15">
                                        <div class="text-center">
                                            <svg class="w-6 h-6 text-red-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <p class="text-[10px] text-red-500 mt-0.5 font-medium">Riesgo</p>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            {{-- Desglose --}}
                            <div class="px-4 pt-4 pb-4 border-t border-cream-200 space-y-2 text-sm">
                                <div class="flex justify-between text-gray-600">
                                    <span>Precio de venta</span>
                                    <span class="tabular-nums font-medium">$<span x-text="formatMoney(parseInt(formData.precio_venta) || 0)"></span></span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>− Costo producción</span>
                                    <span class="tabular-nums">$<span x-text="formatMoney(calcularCostoTotal())"></span></span>
                                </div>
                                @if($overhead > 0)
                                <div class="flex justify-between text-emerald-600">
                                    <span>− Overhead (gastos fijos)</span>
                                    <span class="tabular-nums">${{ number_format($overhead, 0) }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between text-fuchsia-700 font-medium pt-1 border-t border-cream-200">
                                    <span>= Costo total real</span>
                                    <span class="tabular-nums font-bold">$<span x-text="formatMoney(calcularCostoTotalConOverhead())"></span></span>
                                </div>
                                <div class="flex justify-between font-bold pt-2 border-t-2 border-dashed"
                                     :class="calcularGanancia() >= 0 ? 'border-green-300 text-green-700' : 'border-red-300 text-red-600'">
                                    <span>= Ganancia REAL</span>
                                    <span class="tabular-nums text-base">
                                        <span x-text="calcularGanancia() >= 0 ? '+$' : '-$'"></span><span x-text="formatMoney(Math.abs(calcularGanancia()))"></span>
                                        <span class="text-xs font-normal ml-1 opacity-70" x-text="'(' + calcularMargen().toFixed(1) + '%)'"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        </div>
                        
                    </div>
                </div>
                
                {{-- Navegación --}}
                <div class="flex items-center justify-between mt-8 pt-6 border-t border-cream-200">
                    <button type="button" 
                            @click="currentStep > 1 ? prevStep() : window.location.href='{{ route('recetas.index') }}'" 
                            class="btn btn-secondary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span x-text="currentStep === 1 ? 'Cancelar' : 'Anterior'"></span>
                    </button>
                    
                    <div class="flex gap-2">
                        <template x-for="i in 4" :key="i">
                            <button type="button" @click="goToStep(i)"
                                    class="w-2.5 h-2.5 rounded-full transition-all duration-300 hover:scale-110"
                                    :class="currentStep === i 
                                        ? 'bg-gradient-to-r from-brand-500 to-brand-600 scale-125 shadow-sm' 
                                        : (currentStep > i ? 'bg-green-500' : 'bg-cream-300 hover:bg-cream-400')"></button>
                        </template>
                    </div>
                    
                    <button type="button" 
                            x-show="currentStep < 4"
                            @click="nextStep()"
                            class="btn btn-primary">
                        Siguiente
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    
                    <button type="submit" 
                            x-show="currentStep === 4"
                            x-cloak
                            class="btn btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Guardar Receta
                    </button>
                </div>
            </div>
        </form>
        </div>
    
    @push('scripts')
    <script>
        function recetaFormWizard(ingredientes, materiales, overhead, costoHoraCocina, preparaciones) {
            return {
                currentStep: 1,
                steps: ['Información básica', 'Ingredientes', 'Procedimiento', 'Costos y precios'],
                ingredientes: ingredientes,
                materiales: materiales,
                overhead: overhead,
                costoHoraCocina: costoHoraCocina || 0,
                serviciosManual: false,
                preparaciones: preparaciones,
                selectedPreparaciones: [],
                selectedIngredientes: [{ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] }],
                selectedMateriales: [],
                pasos: [{ descripcion: '', tiempo_estimado: null }],
                draggedPasoIndex: null,
                dragOverPasoIndex: null,
                movePaso(fromIndex, toIndex) {
                    if (toIndex < 0 || toIndex >= this.pasos.length || fromIndex === toIndex) return;
                    const [moved] = this.pasos.splice(fromIndex, 1);
                    this.pasos.splice(toIndex, 0, moved);
                },
                onPasoDragStart(index, e) {
                    this.draggedPasoIndex = index;
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', String(index));
                },
                onPasoDragOver(index) {
                    if (this.draggedPasoIndex !== null && this.draggedPasoIndex !== index) {
                        this.dragOverPasoIndex = index;
                    }
                },
                onPasoDrop(index) {
                    if (this.draggedPasoIndex !== null && this.draggedPasoIndex !== index) {
                        this.movePaso(this.draggedPasoIndex, index);
                    }
                    this.draggedPasoIndex = null;
                    this.dragOverPasoIndex = null;
                },
                onPasoDragEnd() {
                    this.draggedPasoIndex = null;
                    this.dragOverPasoIndex = null;
                },
                imagePreview: null,
                formData: {
                    nombre: '',
                    descripcion: '',
                    tiempo_preparacion: '',
                    tiempo_total: '',
                    rendimiento_cantidad: 1,
                    rendimiento_unidad: 'unidad',
                    costo_mano_obra: 0,
                    costo_servicios: 0,
                    costo_otros: 0,
                    precio_venta: ''
                },
                margenSeleccionado: 30,
                
                init() {
                    this.$watch('formData.tiempo_total', (value) => {
                        if (!this.serviciosManual && this.costoHoraCocina > 0) {
                            this.calcularServiciosAuto();
                        }
                    });
                },
                
                calcularServiciosAuto() {
                    if (this.costoHoraCocina > 0 && this.formData.tiempo_total > 0) {
                        const costoServicios = Math.round((this.formData.tiempo_total / 60) * this.costoHoraCocina);
                        this.formData.costo_servicios = costoServicios;
                    }
                },
                
                formatMoney(value) {
                    const num = parseFloat(value) || 0;
                    return num.toLocaleString('es-CO', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
                },
                
                parseMoney(value) {
                    if (typeof value === 'number') return value;
                    if (!value) return 0;
                    let cleaned = value.toString().replace(/\./g, '').replace(/,/g, '.').replace(/[^0-9.\-]/g, '');
                    return parseFloat(cleaned) || 0;
                },
                
                goToStep(step) {
                    if (step < this.currentStep) {
                        this.currentStep = step;
                    } else if (step > this.currentStep && this.validateCurrentStep()) {
                        this.currentStep = step;
                    }
                },
                
                nextStep() {
                    if (this.validateCurrentStep()) {
                        this.currentStep++;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },
                
                prevStep() {
                    this.currentStep--;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },
                
                validateCurrentStep() {
                    if (this.currentStep === 1) {
                        if (!this.formData.nombre.trim()) {
                            Alpine.store('validation').show(['Nombre de la receta']);
                            return false;
                        }
                    }
                    return true;
                },
                
                addIngrediente() {
                    this.selectedIngredientes.push({ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] });
                },
                
                removeIngrediente(index) {
                    this.selectedIngredientes.splice(index, 1);
                    if (this.selectedIngredientes.length === 0) {
                        this.addIngrediente();
                    }
                },

                addMaterial() {
                    this.selectedMateriales.push({ material_id: '', cantidad: 1 });
                },
                
                removeMaterial(index) {
                    this.selectedMateriales.splice(index, 1);
                },

                quickAddMaterial(materialId) {
                    const existingIndex = this.selectedMateriales.findIndex(m => m.material_id == materialId);
                    if (existingIndex >= 0) {
                        this.selectedMateriales[existingIndex].cantidad = (parseInt(this.selectedMateriales[existingIndex].cantidad) || 1) + 1;
                    } else {
                        this.selectedMateriales.push({ material_id: materialId, cantidad: 1 });
                    }
                },

                isMaterialSelected(materialId) {
                    return this.selectedMateriales.some(m => m.material_id == materialId);
                },

                getMaterialCantidad(materialId) {
                    const item = this.selectedMateriales.find(m => m.material_id == materialId);
                    return item ? item.cantidad : 0;
                },

                getMaterialNombre(materialId) {
                    const mat = this.materiales.find(m => m.id == materialId);
                    return mat ? mat.nombre : '';
                },

                getMaterialCosto(materialId) {
                    const mat = this.materiales.find(m => m.id == materialId);
                    return mat ? parseFloat(mat.costo) : 0;
                },

                updateMaterialCosto(index) {
                },

                calcularSubtotalMaterial(index) {
                    const item = this.selectedMateriales[index];
                    if (!item.material_id || !item.cantidad) return 0;
                    const mat = this.materiales.find(m => m.id == item.material_id);
                    if (!mat) return 0;
                    return parseFloat(mat.costo) * parseFloat(item.cantidad);
                },

                calcularCostoMateriales() {
                    let total = 0;
                    this.selectedMateriales.forEach((item, index) => {
                        total += this.calcularSubtotalMaterial(index);
                    });
                    return total;
                },
                
                updateUnidades(index) {
                    const ing = this.ingredientes.find(i => i.id == this.selectedIngredientes[index].ingrediente_id);
                    if (ing) {
                        let unidades = [ing.unidad_base];
                        if (ing.factor_conversiones) {
                            ing.factor_conversiones.forEach(f => {
                                if (!unidades.includes(f.unidad_destino)) {
                                    unidades.push(f.unidad_destino);
                                }
                            });
                        }
                        this.selectedIngredientes[index].unidades = unidades;
                        this.selectedIngredientes[index].unidad = ing.unidad_base;
                    }
                },
                
                // Funciones de cálculo de costos
                calcularCostoIngredientes() {
                    let total = 0;
                    this.selectedIngredientes.forEach(item => {
                        if (item.ingrediente_id && item.cantidad) {
                            const ing = this.ingredientes.find(i => i.id == item.ingrediente_id);
                            if (ing) {
                                let costoUnitario = parseFloat(ing.costo_base) || 0;
                                
                                // Si la unidad es diferente a la base, buscar factor de conversión
                                if (item.unidad && item.unidad !== ing.unidad_base && ing.factor_conversiones) {
                                    const factor = ing.factor_conversiones.find(f => f.unidad_destino === item.unidad);
                                    if (factor) {
                                        costoUnitario = costoUnitario / parseFloat(factor.factor);
                                    }
                                }
                                
                                total += costoUnitario * parseFloat(item.cantidad);
                            }
                        }
                    });
                    return total;
                },
                
                prepABase: {
                    'g':1,'gr':1,'gramo':1,'gramos':1,
                    'kg':1000,'kilo':1000,'kilos':1000,'kilogramo':1000,'kilogramos':1000,
                    'mg':0.001,
                    'ml':1,'cc':1,
                    'l':1000,'lt':1000,'litro':1000,'litros':1000,
                },

                addPreparacion() {
                    this.selectedPreparaciones.push({ preparacion_id: '', cantidad: '', unidad: '' });
                },

                removePreparacion(index) {
                    this.selectedPreparaciones.splice(index, 1);
                },

                getPreparacion(id) {
                    return this.preparaciones.find(p => p.id.toString() === id.toString()) ?? null;
                },

                onPreparacionChange(index) {
                    const prep = this.getPreparacion(this.selectedPreparaciones[index].preparacion_id);
                    this.selectedPreparaciones[index].unidad = prep ? prep.rendimiento_unidad : '';
                },

                getUnidadesCompatibles(rendimientoUnidad) {
                    const u = (rendimientoUnidad || '').toLowerCase();
                    const pesos = ['g','gr','gramo','gramos','kg','kilo','kilos','kilogramo','kilogramos','mg'];
                    const vol   = ['ml','cc','l','lt','litro','litros'];
                    if (pesos.includes(u)) return ['g', 'kg'];
                    if (vol.includes(u))  return ['ml', 'l'];
                    return [rendimientoUnidad];
                },

                calcularCostoPreparacion(index) {
                    const item = this.selectedPreparaciones[index];
                    if (!item.preparacion_id || !item.cantidad) return 0;
                    const prep = this.getPreparacion(item.preparacion_id);
                    if (!prep) return 0;
                    const fUsada = this.prepABase[(item.unidad || '').toLowerCase()] ?? 1;
                    const fRend  = this.prepABase[(prep.rendimiento_unidad || '').toLowerCase()] ?? 1;
                    const cantBase = parseFloat(item.cantidad) * fUsada;
                    const rendBase = parseFloat(prep.rendimiento_cantidad) * fRend;
                    if (rendBase <= 0) return 0;
                    return (cantBase / rendBase) * parseFloat(prep.costo_total);
                },

                getPorcentajeLote(index) {
                    const item = this.selectedPreparaciones[index];
                    if (!item.preparacion_id || !item.cantidad) return '0.0';
                    const prep = this.getPreparacion(item.preparacion_id);
                    if (!prep) return '0.0';
                    const fUsada = this.prepABase[(item.unidad || '').toLowerCase()] ?? 1;
                    const fRend  = this.prepABase[(prep.rendimiento_unidad || '').toLowerCase()] ?? 1;
                    const cantBase = parseFloat(item.cantidad) * fUsada;
                    const rendBase = parseFloat(prep.rendimiento_cantidad) * fRend;
                    if (rendBase <= 0) return '0.0';
                    return ((cantBase / rendBase) * 100).toFixed(1);
                },

                calcularCostoTotalPreparaciones() {
                    return this.selectedPreparaciones.reduce((sum, _, i) => sum + this.calcularCostoPreparacion(i), 0);
                },

                calcularCostoTotal() {
                    const costoIngredientes = this.calcularCostoIngredientes();
                    const costoMateriales = this.calcularCostoMateriales();
                    const costoPreparaciones = this.calcularCostoTotalPreparaciones();
                    const manoObra = parseInt(this.formData.costo_mano_obra) || 0;
                    const servicios = parseInt(this.formData.costo_servicios) || 0;
                    const otros = parseInt(this.formData.costo_otros) || 0;
                    return costoIngredientes + costoMateriales + costoPreparaciones + manoObra + servicios + otros;
                },
                
                calcularCostoTotalConOverhead() {
                    return this.calcularCostoTotal() + this.overhead;
                },
                
                calcularGanancia() {
                    const precioVenta = parseInt(this.formData.precio_venta) || 0;
                    const costoTotal = this.calcularCostoTotalConOverhead();
                    return precioVenta - costoTotal;
                },

                // Ganancia como % sobre el costo (markup): "cuánto gano sobre lo que invertí"
                calcularMargen() {
                    const costo = this.calcularCostoTotalConOverhead();
                    if (costo <= 0) return 0;
                    const ganancia = this.calcularGanancia();
                    return (ganancia / costo) * 100;
                },

                // Precio sugerido con markup sobre costo: precio = costo × (1 + ganancia%)
                calcularPrecioSugerido(margenDeseado) {
                    const costo = this.calcularCostoTotalConOverhead();
                    return Math.round(costo * (1 + margenDeseado / 100));
                },
                
                addPaso() {
                    this.pasos.push({ descripcion: '', tiempo_estimado: null });
                },
                
                removePaso(index) {
                    this.pasos.splice(index, 1);
                    if (this.pasos.length === 0) {
                        this.addPaso();
                    }
                },
                
                previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.imagePreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },
                
                removeImage() {
                    this.imagePreview = null;
                    this.$refs.imageInput.value = '';
                },
                
                submitForm(event) {
                    if (!this.formData.nombre.trim()) {
                        Alpine.store('validation').show(['Nombre de la receta']);
                        this.currentStep = 1;
                        return;
                    }
                    if (!this.formData.precio_venta) {
                        Alpine.store('validation').show(['Precio de venta']);
                        this.currentStep = 4;
                        return;
                    }
                    event.target.submit();
                }
            }
        }
    </script>
    @endpush
    </div>{{-- /flex justify-center --}}
</x-app-layout>
