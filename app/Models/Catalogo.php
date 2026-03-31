<?php
// app/Models/Catalogo.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Catalogo extends Model
{
    use SoftDeletes;

    protected $table = 'catalogo';
    protected $primaryKey = 'id_catalogo';

    protected $fillable = [
        'Nombre',
        'Codigo',
        'Estado',
        'id_unidad',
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
    public function unidadOrganizativa()
    {
        return $this->belongsTo(UnidadOrganizativa::class, 'id_unidad');
    }
}
