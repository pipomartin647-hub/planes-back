<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioRol extends Model
{
    // Nombre de la tabla
    protected $table = 'usuario_rol';

    // Como es una tabla pivote con clave compuesta, no tiene clave primaria "id"
    public $incrementing = false;
    protected $primaryKey = null;

    // Timestamps activos
    public $timestamps = true;

    // Permitir asignación masiva de estos campos
    protected $fillable = [
        'id_usuario',
        'id_rol',
        'estado', // Nuevo campo estado
        'CreatorUserName',
        'CreatorFullUserName',
        'CreatorIP',
    ];

    // Relaciones opcionales (si lo deseas)
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }
}
