<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RedefinirSenhaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            'senha' => ['required', 'string', 'min:8', 'max:16', 'confirmed'],
            'hash' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'senha.required' => 'O campo senha é obrigatório.',
            'senha.string' => 'O campo senha deve ser um texto válido.',
            'senha.min' => 'A senha deve ter no mínimo :min caracteres.',
            'senha.max' => 'A senha deve ter no máximo :max caracteres.',
            'senha.confirmed' => 'A confirmação da senha não corresponde.',
            'hash.required' => 'O campo hash é obrigatório.',
            'hash.string' => 'O campo hash deve ser um texto válido.',
        ];
    }
}
