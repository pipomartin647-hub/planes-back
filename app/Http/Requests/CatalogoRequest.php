<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogoRequest extends FormRequest
{
    public function authorize()
    {
        // Si quieres que sólo usuarios autenticados puedan, deja true
        return auth()->check();
    }

    public function rules()
    {
        // Tomamos el id para la regla unique en update
        $id = $this->input('id_catalogo');

        return [
            'Nombre'     => ['required', 'string', 'max:255'],
            'Codigo'     => [
                'required',
                'string',
                'max:50',
                Rule::unique('catalogo', 'Codigo')->ignore($id, 'id_catalogo'),
            ],
            'id_unidad'  => ['required', 'integer', 'exists:unidad_organizativa,id_unidad'],
            'Estado'     => ['required', 'boolean'],
        ];
    }

    public function attributes()
    {
        return [
            'id_unidad' => 'unidad organizativa',
        ];
    }
}
