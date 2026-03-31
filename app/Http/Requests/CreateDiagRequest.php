<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateDiagRequest extends FormRequest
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
            'nota_o' => 'required|numeric|between:0,100',
            'no_factura' => 'required',
            'evaluador' => 'required',
            'Idioma' => 'required',
            'Carera' => 'required',
        ];
    }
    public function attributes()
    {
        return [
            'Carera' => 'Carrera',
            'nota_d' => 'Nota',
            'nota_o' => 'Nota',
            'no_factura' => 'Factura',
            'evaluador' => 'Evaluador',
        ];
    }
}
