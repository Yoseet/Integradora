<?php

namespace App\Http\Controllers;

use App\Models\Carga;
use App\Models\Grupo;
use App\Models\Materia;
use App\Models\Periodo;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeYear = Periodo::max('anio');
        $cargas = Carga::with(['materia', 'periodo', 'grupos', 'docentes'])
            ->whereHas('periodo', fn ($query) => $query->where('anio', $activeYear))
            ->get();

        return view('carga.index', compact('cargas', 'activeYear'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $periodos = Periodo::orderByDesc('anio')->orderByDesc('nombre')->get();
        $materias = Materia::with('carreras')->orderBy('grado')->orderBy('nombre')->get();
        $grupos = Grupo::with('carrera')->orderBy('grado')->orderBy('letra')->get();
        $docentes = $this->docentesDisponibles();
        $existingCargaPairs = Carga::select(['materia_id', 'periodo_id'])->get()
            ->map(function ($item) {
                return ['materia_id' => $item->materia_id, 'periodo_id' => $item->periodo_id];
            });

        $periodosJs = $periodos->map(function ($periodo) {
            return ['id' => $periodo->id, 'nombre' => $periodo->nombre, 'anio' => $periodo->anio];
        });

        $materiasJs = $materias->map(function ($materia) {
            return [
                'id' => $materia->id,
                'nombre' => $materia->nombre,
                'grado' => $materia->grado,
                'carreras' => $materia->carreras->map(function ($carrera) {
                    return ['id' => $carrera->id, 'nombre' => $carrera->nombre];
                })->toArray(),
            ];
        });

        $gruposJs = $grupos->map(function ($grupo) {
            return [
                'id' => $grupo->id,
                'grado' => $grupo->grado,
                'letra' => $grupo->letra,
                'carrera_id' => $grupo->carrera_id,
                'carrera_nombre' => $grupo->carrera?->nombre ?? '',
            ];
        });

        $docentesJs = $docentes->map(function ($docente) {
            return [
                'id' => $docente->id,
                'nombre' => trim($docente->name . ' ' . $docente->apellido_paterno . ' ' . $docente->apellido_materno),
            ];
        });

        $gradosPorPeriodo = [
            'Enero-Abril' => [2, 5, 8, 11],
            'Mayo-Agosto' => [3, 6, 9],
            'Septiembre-Diciembre' => [1, 4, 7, 10],
        ];

        return view('carga.create', compact(
            'periodosJs',
            'materiasJs',
            'gruposJs',
            'docentesJs',
            'existingCargaPairs',
            'gradosPorPeriodo'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'periodo_id' => ['required', 'exists:periodos,id'],
            'materia_id' => ['required', 'exists:materias,id'],
            'grupos' => ['required', 'array', 'min:1'],
            'grupos.*' => ['integer', 'exists:grupos,id'],
            'docentes' => ['required', 'array', 'min:1'],
            'docentes.*' => ['integer', 'exists:users,id'],
        ]);

        if (Carga::where('materia_id', $validated['materia_id'])
            ->where('periodo_id', $validated['periodo_id'])
            ->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Ya existe una carga registrada para esa materia y periodo.');
        }

        try {
            DB::beginTransaction();

            $carga = Carga::create([
                'materia_id' => $validated['materia_id'],
                'periodo_id' => $validated['periodo_id'],
            ]);

            $carga->grupos()->sync($validated['grupos']);
            $carga->docentes()->sync($validated['docentes']);

            DB::commit();

            return redirect()->route('cargas.index')
                ->with('success', 'Carga creada correctamente.');
        } catch (QueryException $exception) {
            DB::rollBack();
            session()->flash('error', 'No se pudo crear la carga. Verifique los datos e intente de nuevo.');
            return back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Carga $carga)
    {
        $carga->load(['materia.carreras', 'periodo', 'grupos.carrera', 'docentes']);

        return view('carga.show', compact('carga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carga $carga)
    {
        $carga->load(['materia.carreras', 'periodo', 'grupos', 'docentes']);

        $grupos = Grupo::with('carrera')
            ->where('grado', $carga->materia->grado)
            ->whereIn('carrera_id', $carga->materia->carreras->pluck('id'))
            ->orderBy('grado')
            ->orderBy('letra')
            ->get();

        $docentes = $this->docentesDisponibles();

        $gruposJs = $grupos->map(function ($grupo) {
            return [
                'id' => $grupo->id,
                'grado' => $grupo->grado,
                'letra' => $grupo->letra,
                'carrera_nombre' => $grupo->carrera?->nombre ?? '',
            ];
        });

        $docentesJs = $docentes->map(function ($docente) {
            return [
                'id' => $docente->id,
                'nombre' => trim($docente->name . ' ' . $docente->apellido_paterno . ' ' . $docente->apellido_materno),
            ];
        });

        $selectedGroups = old('grupos', $carga->grupos->pluck('id')->toArray());
        $selectedDocentes = old('docentes', $carga->docentes->pluck('id')->toArray());

        return view('carga.edit', compact('carga', 'gruposJs', 'docentesJs', 'selectedGroups', 'selectedDocentes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carga $carga)
    {
        $validated = $request->validate([
            'grupos' => ['required', 'array', 'min:1'],
            'grupos.*' => ['integer', 'exists:grupos,id'],
            'docentes' => ['required', 'array', 'min:1'],
            'docentes.*' => ['integer', 'exists:users,id'],
        ]);

        try {
            DB::beginTransaction();

            $carga->grupos()->sync($validated['grupos']);
            $carga->docentes()->sync($validated['docentes']);

            DB::commit();

            return redirect()->route('cargas.index')
                ->with('success', 'Asignaciones de la carga actualizadas correctamente.');
        } catch (QueryException $exception) {
            DB::rollBack();
            session()->flash('error', 'No se pudo actualizar la carga. Verifique que los grupos y docentes sean válidos.');
            return back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carga $carga)
    {
        try {
            $carga->delete();
            return redirect()->route('cargas.index')
                ->with('success', 'Carga eliminada correctamente.');
        } catch (QueryException $exception) {
            session()->flash('error', 'No se pudo eliminar la carga. Verifique las dependencias y vuelva a intentar.');
            return redirect()->route('cargas.index');
        }
    }

    private function gradosPorPeriodo(string $nombrePeriodo): array
    {
        return match ($nombrePeriodo) {
            'Septiembre-Diciembre' => [1, 4, 7, 10],
            'Enero-Abril' => [2, 5, 8, 11],
            'Mayo-Agosto' => [3, 6, 9],
            default => [],
        };
    }

    private function docentesDisponibles()
    {
        return User::whereHas('roles', function ($query) {
            $query->whereIn('nombre', ['Docente', 'Profesor', 'Profesora']);
        })->orderBy('name')->orderBy('apellido_paterno')->orderBy('apellido_materno')->get();
    }
}
