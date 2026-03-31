<?php

namespace App\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class PersonaRequest extends FormRequest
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

    public function rules(Request $request)
    {
        $rules = [
            'Nombres' => ['required', 'regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/'],
            'ApellidoPaterno' => 'nullable|regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/',
            'ApellidoMaterno' => 'nullable|regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ]*$/',
            'Rol' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'Grado' => 'nullable|regex:/^[a-zA-Z\sáéíóúÁÉÍÓÚñÑ\.]*$/',
        ];

        if ($request->Rol > 2 || Auth::user()->Rol == 1) {
            $rules['UnidadAcademica'] = 'required';
        }

        if ($request->Rol == 3) {
            $rules['selectedCarreras'] = 'required';
        }

        if ($request->Rol == 4) {
            $rules['Carrera'] = 'required';
        }

        return $rules;
    }

    public function attributes()
    {
        return [
            'Nombres' => 'Nombres',
            'ApellidoPaterno' => 'Apellido Paterno',
            'ApellidoMaterno' => 'Apellido Materno',
            'Carrera' => 'Carrera',
            'UnidadAcademica' => 'Unidad Academica',
            'Rol' => 'Rol',
            'email' => 'Email',
            'password' => 'Contraseña',
            'selectedCarreras' => 'Carreras',
            'Grado' => 'Grado',
        ];
    }
}
