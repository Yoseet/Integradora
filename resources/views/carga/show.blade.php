@extends('layouts.principal')

@section('content')
<div class="p-4 md:p-8 max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-3">
            <div class="bg-[#173C4C] p-3 rounded-lg">
                <i class="fas fa-eye text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-[#07142B]">Detalle de la carga</h1>
                <p class="text-gray-600 text-sm">Información completa sobre la materia, periodo, grupos y docentes asignados.</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('cargas.edit', $carga) }}" class="bg-[#568F7C] hover:bg-[#326D6C] text-white px-4 py-3 rounded-lg shadow-lg transition-all duration-300 hover:scale-105">Editar</a>
            <a href="{{ route('cargas.index') }}" class="bg-[#BDDIBD] hover:bg-[#A5C7A8] text-[#07142B] px-4 py-3 rounded-lg shadow-lg transition-all duration-300 hover:scale-105">Volver al listado</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="bg-white rounded-3xl shadow-xl border border-[#173C4C]/10 p-6 space-y-5">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Materia</p>
                <h2 class="text-2xl font-bold text-[#07142B]">{{ $carga->materia->nombre }}</h2>
                <p class="text-sm text-slate-500 mt-1">Grado {{ $carga->materia->grado }}°</p>
            </div>

            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Periodo</p>
                <p class="text-lg font-semibold text-[#07142B]">{{ $carga->periodo->nombre }} {{ $carga->periodo->anio }}</p>
            </div>

            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Carreras</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($carga->materia->carreras as $carrera)
                        <span class="rounded-full bg-[#E9F4EE] px-3 py-1 text-sm text-[#173C4C]">{{ $carrera->nombre }}</span>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Grupos asignados</p>
                @if($carga->grupos->isEmpty())
                    <p class="text-sm text-slate-500">Sin grupos asignados.</p>
                @else
                    <div class="flex flex-wrap gap-2">
                        @foreach($carga->grupos as $grupo)
                            <span class="rounded-full bg-[#BDDIBD] px-3 py-1 text-sm text-[#07142B]">{{ $grupo->grado }}°{{ $grupo->letra }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-[#173C4C]/10 p-6 space-y-5">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-slate-500 mb-2">Docentes asignados</p>
                @if($carga->docentes->isEmpty())
                    <p class="text-sm text-slate-500">Sin docentes asignados.</p>
                @else
                    <div class="space-y-2">
                        @foreach($carga->docentes as $docente)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <p class="font-semibold text-slate-800">{{ trim($docente->name . ' ' . $docente->apellido_paterno . ' ' . $docente->apellido_materno) }}</p>
                                <p class="text-sm text-slate-500">{{ $docente->email ?? 'Sin email' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="rounded-3xl bg-[#F9FAFB] p-4 border border-slate-200">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Creado</p>
                <p class="text-sm text-slate-700">{{ $carga->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</p>
                <p class="text-xs uppercase tracking-[0.3em] text-slate-500 mt-4">Última actualización</p>
                <p class="text-sm text-slate-700">{{ $carga->updated_at?->format('d/m/Y H:i') ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
