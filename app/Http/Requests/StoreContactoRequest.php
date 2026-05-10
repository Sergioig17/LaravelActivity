<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class StoreContactoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $contacto = $this->route('contacto');

        return [
            'nombre' => 'required|string|min:2|max:50',
            'apellidos' => 'required|string|min:2|max:100',
            'direccion' => 'required|string|max:255',
            'correo' => [
                'required',
                'email',
                Rule::unique('contactos', 'correo')->ignore($contacto),
            ],
            'telefono' => 'required|regex:/^[0-9+\-\s()]+$/|min:9|max:20',
        ];
    }


    #[Override]
    public function messages()
    {
        return [
            'correo.unique'=>'Este correo ya esta registrado',
            'telefono.regex'=>'El formato del telefono no es valido',
            'nombre.required'=>'El nombre es obligatorio',
        ];
    }
}
