<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisteredUserRequest extends FormRequest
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
        $telefone = $this->input('telefone');

        if (is_string($email)) {
            // Padronizo o e-mail antes de verificar se ele já está em uso.
            $this->merge([
                'email' => mb_strtolower(trim($email)),
            ]);
        }

        if (is_string($telefone)) {
            // Removo a máscara antes de validar a quantidade de dígitos.
            $this->merge([
                'telefone' => preg_replace('/\D+/', '', $telefone),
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
            'nome' => ['required', 'string', 'min:4', 'max:255'],
            'email' => ['required', 'string', 'email', 'min:5', 'max:255', 'unique:users,email'],
            'telefone' => ['required', 'string', 'min:10', 'max:15'],
            'senha' => ['required', 'string', 'min:8', 'max:16', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.string' => 'O campo nome deve ser uma string.',
            'nome.max' => 'O campo nome não pode ter mais de 255 caracteres.',
            'email.required' => 'O campo email é obrigatório.',
            'email.string' => 'O campo email deve ser uma string.',
            'email.email' => 'O campo email deve ser um endereço de email válido.',
            'email.min' => 'O campo email deve ter no mínimo 5 caracteres.',
            'email.max' => 'O campo email não pode ter mais de 255 caracteres.',
            'email.unique' => 'O email informado já está em uso.',
            'telefone.required' => 'O campo telefone é obrigatório.',
            'telefone.string' => 'O campo telefone deve ser uma string.',
            'telefone.min' => 'O campo telefone deve ter no mínimo 10 caracteres.',
            'telefone.max' => 'O campo telefone não pode ter mais de 15 caracteres.',
            'senha.required' => 'O campo senha é obrigatório.',
            'senha.string' => 'O campo senha deve ser uma string.',
            'senha.min' => 'O campo senha deve ter no mínimo 8 caracteres.',
            'senha.max' => 'O campo senha não pode ter mais de 16 caracteres.',
        ];
    }
}
