<?php
// app/Models/Usuario.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Passport\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, SoftDeletes;

    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'Nombre',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Usuario',
        'Email',
        'Password',
        'Foto',
        'Estado',
        'id_unidad',
        'id_catalogo',          // ← nuevo campo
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

    protected $hidden = ['Password', 'remember_token'];

    // Relaciones
    public function unidadOrganizativa()
    {
        return $this->belongsTo(UnidadOrganizativa::class, 'id_unidad');
    }

    public function catalogo()              // ← nueva relación
    {
        return $this->belongsTo(Catalogo::class, 'id_catalogo');
    }

    public function roles()
    {
        return $this->belongsToMany(
            Rol::class,
            'usuario_rol',
            'id_usuario',
            'id_rol'
        )
            ->withPivot('estado', 'CreatorUserName', 'CreatorFullUserName', 'CreatorIP') // agrega los campos que necesitas
            ->withTimestamps();
    }


    public function planes()
    {
        return $this->hasMany(Plan::class, 'id_usuario');
    }
}
