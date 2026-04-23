@extends('layouts.principal')

@section('content')
<div class="p-4 md:p-8 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-3">
            <div class="bg-[#173C4C] p-3 rounded-lg">
                <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-[#07142B]">Cargas Académicas</h1>
                <p class="text-gray-600 text-sm">Listado de cargas para el año activo {{ $activeYear ?? 'sin datos' }}.</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('cargas.create') }}" class="bg-[#568F7C] hover:bg-[#326D6C] text-white px-4 py-3 rounded-lg shadow-lg transition-all duration-300 hover:scale-105 flex items-center gap-2">
                <i class="fas fa-plus"></i>
                <span>Nueva carga</span>
            </a>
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

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-[#173C4C]/20 animate-fade-in">
        <div class="overflow-x-auto">
            <table class="min-w-full text-[#07142B]">
                <thead class="bg-[#173C4C] text-white">
                    <tr>
                        <th class="px-4 py-4 text-left font-semibold">ID</th>
                        <th class="px-4 py-4 text-left font-semibold">Materia</th>
                        <th class="px-4 py-4 text-left font-semibold">Periodo</th>
                        <th class="px-4 py-4 text-left font-semibold">Grupos</th>
                        <th class="px-4 py-4 text-left font-semibold">Docentes</th>
                        <th class="px-4 py-4 text-center font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($cargas as $carga)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4 text-sm font-medium">{{ $carga->id }}</td>
                            <td class="px-4 py-4 text-sm">{{ $carga->materia->nombre ?? 'Sin materia' }}</td>
                            <td class="px-4 py-4 text-sm">{{ $carga->periodo->nombre ?? '-' }} {{ $carga->periodo->anio ?? '' }}</td>
                            <td class="px-4 py-4 text-sm">
                                @if($carga->grupos->isEmpty())
                                    <span class="text-gray-500">Ninguno</span>
                                @else
                                    {{ $carga->grupos->map(fn($grupo) => $grupo->grado . '°' . $grupo->letra)->join(', ') }}
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm">
                                @if($carga->docentes->isEmpty())
                                    <span class="text-gray-500">Ninguno</span>
                                @else
                                    {{ $carga->docentes->map(fn($docente) => trim($docente->name . ' ' . $docente->apellido_paterno . ' ' . $docente->apellido_materno))->join(', ') }}
                                @endif
                            </td>
                            <td class="px-4 py-4 text-center space-x-1">
                                <a href="{{ route('cargas.show', $carga) }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#BDDIBD] text-[#07142B] hover:bg-[#A5C7A8] transition">Ver</a>
                                <a href="{{ route('cargas.edit', $carga) }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#568F7C] text-white hover:bg-[#326D6C] transition">Editar</a>
                                <form action="{{ route('cargas.destroy', $carga) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('¿Eliminar esta carga?')" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No hay cargas registradas para el periodo activo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
