<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstadoPlan extends Model
{
    use SoftDeletes;

    // ===========================================
    // CONFIGURACIÓN GENERAL DEL MODELO
    // ===========================================

    protected $table = 'estado_plan';
    protected $primaryKey = 'id_estado'; // 👈 CORREGIDO

    protected $fillable = [
        'nombre_estado', // 👈 CORREGIDO
        'CreatorUserName',
        'CreatorFullUserName',
        'CreatorIP',
        'UpdaterUserName',
        'UpdaterFullUserName',
        'UpdaterIP',
        'DeleterUserName',
        'DeleterFullUserName',
        'DeleterIP',
    ];

    // ===========================================
    // RELACIONES
    // ===========================================

    public function planes()
    {
        return $this->hasMany(Plan::class, 'id_estado'); // 👈 CORREGIDO
    }
}
