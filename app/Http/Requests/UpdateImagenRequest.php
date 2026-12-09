<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateImagenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:45'],
            'idSala' => ['required', 'integer', Rule::exists('sala', 'idSala')],
            'estatus' => ['required', Rule::in(['Publicado', 'Borrador'])],
            // El archivo es opcional: al actualizar solo se reasigna sala/estatus/título.
            'archivo' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,gif,webp',
                'max:10240',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'idSala.exists' => 'La sala seleccionada no existe.',
            'archivo.image' => 'El archivo debe ser una imagen válida.',
            'archivo.mimes' => 'Formatos permitidos: JPG, JPEG, PNG, GIF o WebP.',
            'archivo.max' => 'La imagen no debe superar los 10 MB.',
        ];
    }
}
