<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProspectoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'       => ['required', 'string', 'min:5', 'max:100'],
            'telefono'     => ['required', 'digits:10'],
            'direccion'    => ['nullable', 'string', 'max:100'],
            'ciudad_id'    => ['required', 'integer', 'min:1'],
            'estado_id'    => ['required', 'integer', 'min:1'],
            'referencia'   => ['nullable', 'digits:10'],
            'email'        => ['nullable', 'email', 'max:100'],
            'equipo_id'    => ['nullable', 'integer', 'min:1'],
            'plazo_id'     => ['required', 'integer', 'min:1'],
            'apertura'     => ['required', 'date', 'date_format:Y-m-d'],
            'enganche'     => ['required', 'numeric', 'min:0'],
            'total_equipo' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'       => 'El nombre es obligatorio.',
            'nombre.min'            => 'El nombre debe tener al menos 5 caracteres.',
            'telefono.required'     => 'El teléfono es obligatorio.',
            'telefono.digits'       => 'El teléfono debe tener exactamente 10 dígitos.',
            'referencia.digits'     => 'El teléfono de referencia debe tener 10 dígitos.',
            'email.email'           => 'El correo electrónico no tiene un formato válido.',
            'plazo_id.required'     => 'Debe seleccionar un plazo.',
            'apertura.required'     => 'La fecha de apertura es obligatoria.',
            'apertura.date_format'  => 'La fecha de apertura debe tener el formato YYYY-MM-DD.',
            'enganche.required'     => 'El enganche es obligatorio.',
            'enganche.numeric'      => 'El enganche debe ser un valor numérico.',
            'total_equipo.required' => 'El total del equipo es obligatorio.',
            'total_equipo.numeric'  => 'El total del equipo debe ser un valor numérico.',
            'ciudad_id.required'    => 'Debe seleccionar una ciudad.',
            'estado_id.required'    => 'Debe seleccionar un estado.',
        ];
    }
}
