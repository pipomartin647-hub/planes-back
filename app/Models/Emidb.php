<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emidb extends Model
{
    use HasFactory;
    protected $table = 'emidbs';
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'Carrera');
    }

    public function unidadacademica()
    {
        return $this->belongsTo(UnidadAcademica::class, 'UnidadAcademica');
    }
}
