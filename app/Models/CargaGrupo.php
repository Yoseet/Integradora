<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargaGrupo extends Model
{
    protected $table = 'carga_grupo_';

    protected $fillable = [
        'carga_id',
        'grupo_id',
    ];

    public function carga()
    {
        return $this->belongsTo(Carga::class, 'carga_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }
}
