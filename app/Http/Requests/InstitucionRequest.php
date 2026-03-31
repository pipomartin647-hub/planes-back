<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstitucionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    public function rules()
    {
        return [
            'Institucion' => ['required', 'regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/'],
            'Responsable' => ['required', 'regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/'],
            'Correo' => 'required|email',
            'Celular' => 'required',
            'Direccion' => 'required',
        ];
    }

    public function attributes()
    {
        return [
            'Institucion' => 'Institución',
            'Responsable' => 'Responsable',
            'Correo' => 'Correo',
            'Celular' => 'Celular',
            'Direccion' => 'Dirección',
        ];
    }
}
