@extends('layouts.principal')

@section('content')
<div class="p-4 md:p-8 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-3">
            <div class="bg-[#173C4C] p-3 rounded-lg">
                <i class="fas fa-plus text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-[#07142B]">Crear nueva carga</h1>
                <p class="text-gray-600 text-sm">Selecciona periodo, grado, materia, grupos y docentes.</p>
            </div>
        </div>

        <a href="{{ route('cargas.index') }}" class="bg-[#BDDIBD] hover:bg-[#A5C7A8] text-[#07142B] px-4 py-3 rounded-lg shadow-lg transition-all duration-300 hover:scale-105">Volver al listado</a>
    </div>

    @if(session('success'))
        <div class="bg-[#85B093] border border-[#568F7C] text-[#07142B] px-4 py-3 rounded-lg mb-6 shadow-lg animate-fade-in flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-[#173C4C] hover:text-[#000009] transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 shadow-lg animate-fade-in flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-800 hover:text-red-900 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <div x-data="cargaForm()" x-cloak class="bg-white rounded-3xl shadow-xl border border-[#173C4C]/10 p-6">
        <form action="{{ route('cargas.store') }}" method="POST" @submit="if (cargaExiste) { $event.preventDefault(); }" class="space-y-8">
            @csrf
            <input type="hidden" name="grado" :value="selectedGrado" />

            <div class="grid gap-6">
                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-slate-700">1. Periodo</label>
                    <select x-model="selectedPeriodo" name="periodo_id" @change="onPeriodoChange()" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-700 outline-none focus:border-[#173C4C] focus:ring-2 focus:ring-[#173C4C]/20 transition">
                        <option value="">Seleccione un periodo</option>
                        <template x-for="periodo in periodos" :key="periodo.id">
                            <option :value="periodo.id" x-text="periodo.nombre + ' ' + periodo.anio"></option>
                        </template>
                    </select>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-slate-700">2. Grado</label>
                    <div class="grid grid-cols-2 gap-3">
                        <template x-for="grado in gradoOptions" :key="grado">
                            <button type="button" @click="onGradoSelect(grado)" :class="selectedGrado == grado ? 'bg-[#568F7C] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'" class="rounded-2xl px-4 py-3 font-semibold transition">
                                <span x-text="grado + '°'"></span>
                            </button>
                        </template>
                        <template x-if="gradoOptions.length === 0">
                            <div class="col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-slate-500">Selecciona primero un periodo.</div>
                        </template>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-slate-700">3. Materia</label>
                    <select x-model="selectedMateriaId" name="materia_id" @change="onMateriaChange()" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-700 outline-none focus:border-[#173C4C] focus:ring-2 focus:ring-[#173C4C]/20 transition">
                        <option value="">Seleccione una materia</option>
                        <template x-for="materia in materiasDisponibles" :key="materia.id">
                            <option :value="materia.id" x-text="materia.nombre + ' (' + materia.carreras.map(c => c.nombre).join(', ') + ')' "></option>
                        </template>
                    </select>
                </div>

                <div x-show="cargaExiste" class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">Advertencia</p>
                    <p>Ya existe una carga con esta materia y periodo. Cambia la materia o el periodo antes de guardar.</p>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-slate-700">4. Grupos</label>
                    <template x-if="gruposDisponibles.length > 0">
                        <div class="grid sm:grid-cols-2 gap-3">
                            <template x-for="grupo in gruposDisponibles" :key="grupo.id">
                                <label class="rounded-2xl border border-slate-200 p-4 flex items-center gap-3 cursor-pointer hover:border-[#173C4C] transition">
                                    <input type="checkbox" name="grupos[]" :value="grupo.id" x-model="selectedGroups" class="h-4 w-4 text-[#173C4C] border-slate-300 rounded" />
                                    <span x-text="grupo.grado + '°' + grupo.letra + ' (' + grupo.carrera_nombre + ')' "></span>
                                </label>
                            </template>
                        </div>
                    </template>
                    <template x-if="gruposDisponibles.length === 0">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-slate-500">Elige un grado y una materia para ver los grupos disponibles.</div>
                    </template>
                </div>

                <div class="space-y-3">
                    <label class="block text-sm font-semibold text-slate-700">5. Docentes</label>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <template x-for="docente in docentes" :key="docente.id">
                            <label class="rounded-2xl border border-slate-200 p-4 flex items-center gap-3 cursor-pointer hover:border-[#173C4C] transition">
                                <input type="checkbox" name="docentes[]" :value="docente.id" x-model="selectedDocentes" class="h-4 w-4 text-[#173C4C] border-slate-300 rounded" />
                                <span x-text="docente.nombre"></span>
                            </label>
                        </template>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-slate-600">La materia y el periodo no se pueden modificar luego de guardar.</div>
                <button type="submit" :disabled="cargaExiste || selectedGroups.length === 0 || selectedDocentes.length === 0 || !selectedPeriodo || !selectedGrado || !selectedMateriaId" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#173C4C] px-6 py-3 text-white font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed hover:bg-[#0f2a3a]">
                    <i class="fas fa-save"></i>
                    Guardar carga
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function cargaForm() {
    return {
        periodos: @json($periodosJs),
        materias: @json($materiasJs),
        grupos: @json($gruposJs),
        docentes: @json($docentesJs),
        existingCargaPairs: @json($existingCargaPairs->toArray()),
        gradosPorPeriodo: @json($gradosPorPeriodo),
        selectedPeriodo: '{{ old('periodo_id', '') }}',
        selectedGrado: '{{ old('grado', '') }}',
        selectedMateriaId: '{{ old('materia_id', '') }}',
        selectedGroups: @json(old('grupos', [])),
        selectedDocentes: @json(old('docentes', [])),

        get gradoOptions() {
            const periodo = this.periodos.find(item => String(item.id) === String(this.selectedPeriodo));
            return periodo ? this.gradosPorPeriodo[periodo.nombre] ?? [] : [];
        },

        get materiasDisponibles() {
            return this.materias.filter(item => String(item.grado) === String(this.selectedGrado));
        },

        get gruposDisponibles() {
            if (!this.selectedGrado) {
                return [];
            }
            return this.grupos.filter(item => String(item.grado) === String(this.selectedGrado));
        },

        get cargaExiste() {
            return this.existingCargaPairs.some(pair => String(pair.materia_id) === String(this.selectedMateriaId) && String(pair.periodo_id) === String(this.selectedPeriodo));
        },

        onPeriodoChange() {
            this.selectedGrado = '';
            this.selectedMateriaId = '';
            this.selectedGroups = [];
        },

        onGradoSelect(grado) {
            this.selectedGrado = grado;
            this.selectedMateriaId = '';
            this.selectedGroups = [];
        },

        onMateriaChange() {
            this.selectedGroups = [];
        },
    };
}
</script>
@endsection