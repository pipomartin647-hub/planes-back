<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProgRequest extends FormRequest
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
            'nota_d' => 'required|numeric|between:0,100',
            'nivel' => 'required',
            'Idioma' => 'required',
            'Carera' => 'required',
        ];
    }
    public function attributes()
    {
        return [
            'Carera' => 'Carrera',
            'nota_d' => 'Promedio',
            'nivel' => 'Nivel',
        ];
    }
}
