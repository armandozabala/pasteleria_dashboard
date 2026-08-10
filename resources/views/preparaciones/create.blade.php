<x-app-layout>
    <x-slot name="title">Nueva Preparación</x-slot>

    <div class="flex justify-center w-full">
    <div x-data="preparacionForm({{ Js::from($ingredientes) }})" class="w-full max-w-2xl">

        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('preparaciones.index') }}" class="p-2 hover:bg-cream-200 transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-2xl font-display font-bold text-pastry-dark">Nueva Preparación</h1>
        </div>

        <form action="{{ route('preparaciones.store') }}" method="POST" @submit.prevent="submitForm($event)">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Info básica --}}
            <div class="card card-body space-y-5 mb-6">
                <h3 class="font-semibold text-pastry-dark text-lg border-b border-cream-200 pb-3">Información básica</h3>

                <div>
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-input" placeholder="Ej: Crema de Fruta" required>
                </div>

                <div>
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" rows="2" class="form-input" placeholder="Notas opcionales..."></textarea>
                </div>

                <div>
                    <label class="form-label">Unidad del rendimiento *</label>
                    <div class="flex gap-3 items-center">
                        <select name="rendimiento_unidad" x-model="rendimientoUnidad" class="form-select w-32">
                            <option value="g">g</option>
                            <option value="kg">kg</option>
                            <option value="ml">ml</option>
                            <option value="litros">litros</option>
                            <option value="unidades">unidades</option>
                            <option value="porciones">porciones</option>
                        </select>
                        <div class="flex-1 bg-cream-50 border-b border-cream-300 px-4 py-2.5 flex items-center justify-between">
                            <span class="text-sm text-gray-500">Rendimiento calculado:</span>
                            <span class="font-mono font-semibold text-pastry-dark"
                                  x-text="calcularRendimientoEnUnidad(rendimientoUnidad).toFixed(2) + ' ' + rendimientoUnidad"></span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">El rendimiento se calcula automáticamente sumando los ingredientes</p>
                    <input type="hidden" name="rendimiento_cantidad" :value="calcularRendimientoEnUnidad(rendimientoUnidad)">
                </div>
            </div>

            {{-- Ingredientes --}}
            <div class="card card-body space-y-4 mb-6">
                <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                    <h3 class="font-semibold text-pastry-dark text-lg">Ingredientes</h3>
                    <span class="text-sm text-amber-700 font-mono font-semibold" x-text="'Costo total: $' + formatMoney(calcularCostoTotal())"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in selectedIngredientes" :key="index">
                        <div class="p-4 bg-cream-50 border-l-2 border-cream-300">
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xs font-medium text-gray-500">Ingrediente #<span x-text="index + 1"></span></span>
                                <button type="button" @click="removeIngrediente(index)" class="p-1 text-red-500 hover:bg-red-100 transition-colors">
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
                                            <input type="text" x-model="search" @focus="open = true" @input="open = true"
                                                   placeholder="Buscar ingrediente..." class="form-input pl-9" autocomplete="off">
                                        </div>
                                        <div x-show="open" x-cloak
                                             class="absolute z-50 w-full mt-1 border border-cream-200 max-h-64 overflow-y-auto" style="background-color:#fdf6ef;box-shadow:3px 3px 10px rgba(0,0,0,0.15);">
                                            <template x-for="ing in ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase()))" :key="ing.id">
                                                <button type="button"
                                                        @click="item.ingrediente_id = ing.id; updateUnidades(index); search = ing.nombre; open = false"
                                                        :class="item.ingrediente_id == ing.id ? 'bg-fuchsia-50 border-l-4 border-fuchsia-400' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                                        class="w-full text-left px-3 py-2.5 border-b border-gray-100 last:border-0 transition-colors">
                                                    <div class="flex items-center justify-between gap-3">
                                                        <div class="flex items-center gap-2.5 min-w-0">
                                                            <div class="w-8 h-8 bg-fuchsia-100 flex items-center justify-center flex-shrink-0">
                                                                <span class="text-xs font-bold text-fuchsia-700" x-text="ing.nombre.substring(0,2).toUpperCase()"></span>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="font-semibold text-sm text-gray-800" x-text="ing.nombre"></p>
                                                                <p class="text-xs text-gray-400" x-text="ing.unidad_base"></p>
                                                            </div>
                                                        </div>
                                                        <span class="text-sm font-bold text-green-600 flex-shrink-0"
                                                              x-text="'$' + parseFloat(ing.costo_base).toLocaleString('es-CO', {minimumFractionDigits:2, maximumFractionDigits:2})"></span>
                                                    </div>
                                                </button>
                                            </template>
                                            <div x-show="ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase())).length === 0"
                                                 class="px-4 py-4 text-sm text-gray-400 text-center">
                                                Sin resultados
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
                                <div x-show="item.ingrediente_id && item.cantidad" class="text-right text-xs text-amber-700 font-mono">
                                    Costo: $<span x-text="formatMoney(calcularSubtotal(index))"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <button type="button" @click="addIngrediente()" class="btn btn-secondary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Agregar Ingrediente
                </button>

                <input type="hidden" name="ingredientes_data" :value="JSON.stringify(selectedIngredientes)">
            </div>

            <div class="flex gap-3">
                <a href="{{ route('preparaciones.index') }}" class="btn btn-secondary flex-1">Cancelar</a>
                <button type="submit" class="btn btn-primary flex-1">Guardar Preparación</button>
            </div>
        </form>
    </div>
    </div>{{-- /flex justify-center --}}

    <script>
    function preparacionForm(ingredientes) {
        return {
            ingredientes,
            rendimientoUnidad: 'g',
            selectedIngredientes: [{ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] }],

            addIngrediente() {
                this.selectedIngredientes.push({ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] });
            },

            removeIngrediente(index) {
                this.selectedIngredientes.splice(index, 1);
                if (this.selectedIngredientes.length === 0) this.addIngrediente();
            },

            updateUnidades(index) {
                const ing = this.ingredientes.find(i => i.id == this.selectedIngredientes[index].ingrediente_id);
                if (!ing) return;
                let unidades = [ing.unidad_base];
                (ing.factor_conversiones ?? []).forEach(f => {
                    if (!unidades.includes(f.unidad_destino)) unidades.push(f.unidad_destino);
                });
                this.selectedIngredientes[index].unidades = unidades;
                this.selectedIngredientes[index].unidad = ing.unidad_base;
            },

            calcularSubtotal(index) {
                const item = this.selectedIngredientes[index];
                if (!item.ingrediente_id || !item.cantidad) return 0;
                const ing = this.ingredientes.find(i => i.id == item.ingrediente_id);
                if (!ing) return 0;
                let costoUnitario = parseFloat(ing.costo_base) || 0;
                if (item.unidad && item.unidad !== ing.unidad_base && ing.factor_conversiones) {
                    const factor = ing.factor_conversiones.find(f => f.unidad_destino === item.unidad);
                    if (factor) costoUnitario = costoUnitario / parseFloat(factor.factor);
                }
                return costoUnitario * parseFloat(item.cantidad);
            },

            calcularCostoTotal() {
                return this.selectedIngredientes.reduce((sum, _, i) => sum + this.calcularSubtotal(i), 0);
            },

            calcularRendimientoEnUnidad(unidad) {
                const aBase = {
                    'g':1,'gr':1,'gramo':1,'gramos':1,
                    'kg':1000,'kilo':1000,'kilos':1000,'kilogramo':1000,'kilogramos':1000,
                    'mg':0.001,
                    'ml':1,'cc':1,
                    'l':1000,'lt':1000,'litro':1000,'litros':1000,
                };
                let totalBase = 0;
                this.selectedIngredientes.forEach(item => {
                    if (!item.ingrediente_id || !item.cantidad) return;
                    const f = aBase[(item.unidad || '').toLowerCase()];
                    if (f !== undefined) totalBase += parseFloat(item.cantidad) * f;
                });
                const fUnidad = aBase[(unidad || '').toLowerCase()] ?? 1;
                return totalBase / fUnidad;
            },

            formatMoney(value) {
                return (parseFloat(value) || 0).toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },

            submitForm(event) {
                event.target.submit();
            },
        };
    }
    </script>
</x-app-layout>
