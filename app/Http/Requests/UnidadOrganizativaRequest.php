<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnidadOrganizativaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'Nombre' => 'required|string|max:255',
            'Codigo' => 'required|string|max:50|unique:unidad_organizativa,Codigo' . ($this->id_unidad ? ",{$this->id_unidad},id_unidad" : ''),
            'Estado' => 'required|boolean',
        ];
    }
}
