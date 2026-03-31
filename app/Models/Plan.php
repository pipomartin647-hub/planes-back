<?php
// app/Models/Plan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use SoftDeletes;

    protected $table      = 'plan';
    protected $primaryKey = 'id_plan';

    protected $fillable = [
        'Nombre',
        'Ubicacion',
        'motivo',
        'descripcion',
        'id_estado',
        'id_tipo',
        'id_unidad',
        'id_usuario',
        'id_catalogo',
        'fecha_presentacion',           // ← nuevo
        'ultima_modificacion',          // ← nuevo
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


    /* ───────── Relaciones ───────── */
    public function tipoPlan()
    {
        return $this->belongsTo(TipoPlan::class, 'id_tipo');
    }

    public function unidadOrganizativa()
    {
        return $this->belongsTo(UnidadOrganizativa::class, 'id_unidad');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    public function catalogo()
    {
        return $this->belongsTo(Catalogo::class, 'id_catalogo'); // Ajusta el nombre de la clave foránea si es diferente
    }
    public function estadoPlan()
    {
        return $this->belongsTo(EstadoPlan::class, 'id_estado', 'id_estado');
    }
}
