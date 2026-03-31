<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateInstRequest extends FormRequest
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
            'Instituto' => 'required',
            'Idioma' => 'required',
            'nota_d' => 'required|numeric|between:0,100',
            'observ' => 'required',
            'Carera' => 'required',
        ];
    }
    public function attributes()
    {
        return [
            'Carera' => 'Carrera',
            'Instituto' => 'Institucion',
            'Idioma' => 'Idioma',
            'nota_d' => 'Promedio',
            'observ' => 'Certificado',
        ];
    }
}
