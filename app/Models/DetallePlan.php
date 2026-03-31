<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetallePlan extends Model
{
    use SoftDeletes;

    protected $table = 'detalle_plan';
    protected $primaryKey = 'id_detalle';
    public $timestamps = true;

    protected $fillable = [
        'id_plan',
        'id_tipo',
        'id_estado', // 👈 agregado
        'version',
        'fase_1',
        'fase_2',
        'fase_3',
        'fase_4',
        'fase_5',
        'fase_6',
        'fase_7',
        'fase_8',
        'fase_9',
        'fase_10',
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

    protected $casts = [
        'fase_1' => 'array',
        'fase_2' => 'array',
        'fase_3' => 'array',
        'fase_4' => 'array',
        'fase_5' => 'array',
        'fase_6' => 'array',
        'fase_7' => 'array',
        'fase_8' => 'array',
        'fase_9' => 'array',
        'fase_10' => 'array',
    ];

    // Relaciones
    public function plan()
    {
        return $this->belongsTo(Plan::class, 'id_plan');
    }

    public function tipoPlan()
    {
        return $this->belongsTo(TipoPlan::class, 'id_tipo');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoPlan::class, 'id_estado', 'id_estado'); // 👈 nueva relación
    }
}
