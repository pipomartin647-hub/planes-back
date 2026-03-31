<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlumnoRequest extends FormRequest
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
            'paterno' => 'required',
            'materno' => 'required',
            'nombre' => 'required',
            'ci' => 'required',
            'cite' => 'required',
            'Carrera' => 'required',
            'gestion' => 'required|numeric|between:2000,2100',
            'motivo' => 'required',
            'nota_d' => 'required|numeric|between:0,100',
            'nota_o' => 'nullable|numeric|between:0,100',
        ];
    }
    public function attributes()
    {
        return [
            'paterno' => 'Apellido Paterno',
            'materno' => 'Apellido Materno',
            'nombre' => 'Nombre',
            'ci' => 'Cédula de Identidad',
            'Carrera' => 'Carrera',
            'gestion' => 'Gestion',
            'motivo' => 'Tipo de certificado',
            'nota_d' => 'Nota',
            'nota_o' => 'Nota',

        ];
    }
}
