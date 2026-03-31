<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EvaluadorRequest extends FormRequest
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
            'Evaluador' => ['required', 'regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ\.]*$/'],
            'Cedula' => 'required',
            'Celular' => 'required',
        ];
    }

    public function attributes()
    {
        return [
            'Evaluador' => 'Evaluador',
            'Cedula' => 'Cedula',
            'Celular' => 'Celular',
        ];
    }
}
