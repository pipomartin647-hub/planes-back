<?php
// app/Http/Requests/PlanRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlanRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->input('id_plan');

        return [
            'Nombre'      => 'required|string|max:150',
            'Ubicacion'   => 'nullable|string|max:255',
            'Estado'      => 'required|boolean',
            'id_unidad'   => 'required|integer|exists:unidad_organizativa,id_unidad',
            'id_usuario'  => 'required|integer|exists:usuario,id_usuario',
            'motivo'      => 'required|string|max:250', // Nueva regla
            'descripcion' => 'required|string',        // Nueva regla
        ];
    }

    public function messages()
    {
        return [
            'Nombre.required'     => 'El nombre del plan es obligatorio.',
            'Ubicacion.required'  => 'La ubicación es obligatoria.',
            'Estado.required'     => 'El estado es obligatorio.',
            'id_unidad.exists'    => 'La unidad organizativa seleccionada no existe.',
            'id_usuario.exists'   => 'El usuario seleccionado no existe.',
            'motivo.required'     => 'El motivo es obligatorio.', // Nuevo mensaje
            'descripcion.required' => 'La descripción es obligatoria.', // Nuevo mensaje
        ];
    }
}
