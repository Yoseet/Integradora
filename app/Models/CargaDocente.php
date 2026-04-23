<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargaDocente extends Model
{
    protected $fillable = [
        'carga_id',
        'docente_id',
    ];

    public function carga()
    {
        return $this->belongsTo(Carga::class, 'carga_id');
    }

    public function docente()
    {
        return $this->belongsTo(User::class, 'docente_id');
    }
}
