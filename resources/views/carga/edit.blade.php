@extends('layouts.principal')

@section('content')
<div class="p-4 md:p-8 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-3">
            <div class="bg-[#173C4C] p-3 rounded-lg">
                <i class="fas fa-edit text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-[#07142B]">Editar carga</h1>
                <p class="text-gray-600 text-sm">Solo puedes modificar grupos y docentes asignados.</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('cargas.index') }}" class="bg-[#BDDIBD] hover:bg-[#A5C7A8] text-[#07142B] px-4 py-3 rounded-lg shadow-lg transition-all duration-300 hover:scale-105">Volver al listado</a>
            <a href="{{ route('cargas.show', $carga) }}" class="bg-[#568F7C] hover:bg-[#326D6C] text-white px-4 py-3 rounded-lg shadow-lg transition-all duration-300 hover:scale-105">Ver carga</a>
        </div>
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

    <div x-data="editCargaForm()" x-cloak class="bg-white rounded-3xl shadow-xl border border-[#173C4C]/10 p-6">
        <form action="{{ route('cargas.update', $carga) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid gap-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Materia</p>
                        <p class="text-lg font-semibold text-slate-800">{{ $carga->materia->nombre }}</p>
                        <p class="text-sm text-slate-500 mt-1">{{ $carga->materia->grado }}°</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Periodo</p>
                        <p class="text-lg font-semibold text-slate-800">{{ $carga->periodo->nombre }} {{ $carga->periodo->anio }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Carreras de la materia</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($carga->materia->carreras as $carrera)
                            <span class="rounded-full bg-[#E9F4EE] px-3 py-1 text-sm text-[#173C4C]">{{ $carrera->nombre }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-3">
                    <h2 class="text-xl font-semibold text-[#07142B]">Grupos disponibles</h2>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <template x-for="grupo in grupos" :key="grupo.id">
                            <label class="rounded-2xl border border-slate-200 p-4 flex items-center gap-3 cursor-pointer hover:border-[#173C4C] transition">
                                <input type="checkbox" name="grupos[]" :value="grupo.id" x-model="selectedGroups" class="h-4 w-4 text-[#173C4C] border-slate-300 rounded" />
                                <span x-text="grupo.grado + '°' + grupo.letra + ' (' + grupo.carrera_nombre + ')' "></span>
                            </label>
                        </template>
                    </div>
                </div>

                <div class="space-y-3">
                    <h2 class="text-xl font-semibold text-[#07142B]">Docentes disponibles</h2>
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
                <div class="text-sm text-slate-600">Materia y periodo no se pueden modificar.</div>
                <button type="submit" :disabled="selectedGroups.length === 0 || selectedDocentes.length === 0" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#173C4C] px-6 py-3 text-white font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed hover:bg-[#0f2a3a]">
                    <i class="fas fa-save"></i>
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function editCargaForm() {
    return {
        grupos: @json($grupos->map(fn($grupo) => ['id' => $grupo->id, 'grado' => $grupo->grado, 'letra' => $grupo->letra, 'carrera_nombre' => $grupo->carrera->nombre ?? ''])),
        docentes: @json($docentes->map(fn($docente) => ['id' => $docente->id, 'nombre' => trim($docente->name . ' ' . $docente->apellido_paterno . ' ' . $docente->apellido_materno)])),
        selectedGroups: @json(old('grupos', $carga->grupos->pluck('id')->toArray())),
        selectedDocentes: @json(old('docentes', $carga->docentes->pluck('id')->toArray())),
    };
}
</script>
@endsection
