<?php
// app/Models/PlanCompletado.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanCompletado extends Model
{
    use SoftDeletes;

    protected $table = 'plan_completado';
    protected $primaryKey = 'id_plan_completado';

    protected $fillable = [
        'id_plan_origen',
        'id_plan_final',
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
    // 🔗 RELACIONES
    // ===========================================

    // Relación con el plan origen (el plan que fue combinado)
    public function planOrigen()
    {
        return $this->belongsTo(Plan::class, 'id_plan_origen');
    }

    // Relación con el plan final (el plan combinado resultante)
    public function planFinal()
    {
        return $this->belongsTo(Plan::class, 'id_plan_final');
    }
}
