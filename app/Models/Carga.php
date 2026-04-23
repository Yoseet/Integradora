<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carga extends Model
{
    protected $table = 'carga';

    protected $fillable = [
        'materia_id',
        'periodo_id',
    ];

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'periodo_id');
    }

    public function grupos()
    {
        return $this->belongsToMany(Grupo::class, 'carga_grupo_', 'carga_id', 'grupo_id');
    }

    public function docentes()
    {
        return $this->belongsToMany(User::class, 'carga_docentes', 'carga_id', 'docente_id');
    }
}
