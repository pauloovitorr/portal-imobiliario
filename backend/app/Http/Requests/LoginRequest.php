<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            // Uso a mesma grafia de e-mail que adotei no cadastro.
            $this->merge([
                'email' => mb_strtolower(trim($email)),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'min:5', 'max:255'],
            'senha' => ['required', 'string', 'min:8', 'max:16'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.string' => 'O campo e-mail deve ser um texto válido.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.min' => 'O campo e-mail deve ter no mínimo :min caracteres.',
            'email.max' => 'O campo e-mail não pode ter mais de :max caracteres.',

            'senha.required' => 'O campo senha é obrigatório.',
            'senha.string' => 'O campo senha deve ser um texto válido.',
            'senha.min' => 'A senha deve ter no mínimo :min caracteres.',
            'senha.max' => 'A senha deve ter no máximo :max caracteres.',
        ];
    }
}
