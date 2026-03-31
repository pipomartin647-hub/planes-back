<?php
// app/Models/UnidadOrganizativa.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnidadOrganizativa extends Model
{
    use SoftDeletes;

    protected $table = 'unidad_organizativa';
    protected $primaryKey = 'id_unidad';

    protected $fillable = [
        'Nombre',
        'Codigo',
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
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_unidad');
    }

    public function catalogos()
    {
        return $this->hasMany(Catalogo::class, 'id_unidad');
    }

    public function planes()
    {
        return $this->hasMany(Plan::class, 'id_unidad');
    }
}
