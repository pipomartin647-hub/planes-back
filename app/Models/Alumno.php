<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;
    protected $table = 'Alumno';
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'Carrera');
    }

    public function coordinador()
    {
        return $this->belongsTo(Coordinador::class, 'Coordinador');
    }
}
