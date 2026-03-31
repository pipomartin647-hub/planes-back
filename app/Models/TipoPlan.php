<?php
// app/Models/TipoPlan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoPlan extends Model
{
    use SoftDeletes;

    protected $table = 'tipo_plan';
    protected $primaryKey = 'id_tipo';

    protected $fillable = [
        'Nombre',
        'Estado',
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

    // Relaciones
    public function planes()
    {
        return $this->hasMany(Plan::class, 'id_tipo');
    }
}
