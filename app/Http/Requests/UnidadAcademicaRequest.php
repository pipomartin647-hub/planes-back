<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnidadAcademicaRequest extends FormRequest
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
            'UnidadAcademica' => ['required', 'regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/'],
            'Sigla' => ['required', 'regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/'],
            'Alias' => ['required', 'regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/'],
        ];
    }

    public function attributes()
    {
        return [
            'UnidadAcademica' => 'Nombre',
            'Sigla' => 'Sigla',
            'Alias' => 'Lugar',
        ];
    }
}
