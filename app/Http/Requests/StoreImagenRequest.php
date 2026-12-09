<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreImagenRequest extends FormRequest
{
    public function authorize(): bool
    {
        // El acceso ya está restringido por los middleware auth + admin en las rutas.
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:45'],
            'archivo' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,gif,webp',
                'max:10240', // 10 MB de entrada; se comprime en el backend.
            ],
            'idSala' => ['required', 'integer', Rule::exists('sala', 'idSala')],
            'estatus' => ['required', Rule::in(['Publicado', 'Borrador'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'archivo.required' => 'Debes seleccionar un archivo de imagen.',
            'archivo.image' => 'El archivo debe ser una imagen válida.',
            'archivo.mimes' => 'Formatos permitidos: JPG, JPEG, PNG, GIF o WebP.',
            'archivo.max' => 'La imagen no debe superar los 10 MB.',
            'idSala.exists' => 'La sala seleccionada no existe.',
        ];
    }
}
