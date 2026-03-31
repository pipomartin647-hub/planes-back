<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest
{
    public function authorize()
    {
        return true; // o lógica de autorización si la necesitas
    }

    public function rules()
    {
        $id = $this->input('id_usuario');

        return [
            'Nombre'           => 'required|string|max:100',
            'ApellidoPaterno'  => 'required|string|max:100',
            'ApellidoMaterno'  => 'required|string|max:100',
            'Usuario'          => [
                'required',
                'string',
                'max:50',
                Rule::unique('usuario', 'Usuario')->ignore($id, 'id_usuario'),
            ],
            'Email'            => [
                'required',
                'email',
                'max:150',
                Rule::unique('usuario', 'Email')->ignore($id, 'id_usuario'),
            ],
            'password'         => $id ? 'nullable|min:6' : 'required|min:6',
            'id_unidad'        => 'nullable|integer|exists:unidad_organizativa,id_unidad',
            'Estado'           => 'required|boolean',
            'selectedRoles'    => 'array',
            'selectedRoles.*'  => 'integer|exists:rol,id_rol',
        ];
    }

    public function messages()
    {
        return [
            'Nombre.required'          => 'El nombre es obligatorio.',
            'Usuario.unique'           => 'El nombre de usuario ya está en uso.',
            'Email.unique'             => 'El correo ya está registrado.',
            'password.required'        => 'La contraseña es obligatoria.',
            'selectedRoles.*.exists'   => 'Rol inválido seleccionado.',
        ];
    }
}
