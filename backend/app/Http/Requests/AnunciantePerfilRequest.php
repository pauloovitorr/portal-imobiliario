<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnunciantePerfilRequest extends FormRequest
{
    private const UFS = [
        'AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA',
        'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN',
        'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO',
    ];

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $cpf = $this->input('cpf');
        $cnpj = $this->input('cnpj');
        $razaoSocial = $this->input('razao_social');
        $creci = $this->input('creci');
        $creciUf = $this->input('creci_uf');

        $this->merge([
            'cpf' => is_string($cpf) ? preg_replace('/\D+/', '', $cpf) : $cpf,
            'cnpj' => is_string($cnpj) ? strtoupper(preg_replace('/[^A-Za-z0-9]+/', '', $cnpj)) : $cnpj,
            'razao_social' => is_string($razaoSocial) ? trim($razaoSocial) : $razaoSocial,
            'creci' => is_string($creci) ? trim($creci) : $creci,
            'creci_uf' => is_string($creciUf) ? strtoupper(trim($creciUf)) : $creciUf,
        ]);
    }

    public function rules(): array
    {
        $perfil = (string) $this->input('perfil');

        return [
            'perfil' => ['required', Rule::in(['proprietario', 'corretor', 'empresa'])],
            'cpf' => [
                Rule::requiredIf(fn () => in_array($perfil, ['proprietario', 'corretor'], true)),
                'nullable',
                'string',
                'digits:11',
            ],
            'cnpj' => [
                Rule::requiredIf(fn () => $perfil === 'empresa'),
                'nullable',
                'string',
                'regex:/^[A-Z0-9]{14}$/',
            ],
            'razao_social' => [
                Rule::requiredIf(fn () => $perfil === 'empresa'),
                'nullable',
                'string',
                'max:160',
            ],
            'creci' => [
                Rule::requiredIf(fn () => in_array($perfil, ['corretor', 'empresa'], true)),
                'nullable',
                'string',
                'max:30',
            ],
            'creci_uf' => [
                Rule::requiredIf(fn () => in_array($perfil, ['corretor', 'empresa'], true)),
                'nullable',
                'string',
                Rule::in(self::UFS),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'perfil.in' => 'Escolha um perfil para continuar.',
            'cpf.digits' => 'Informe o CPF com 11 dígitos.',
            'cnpj.regex' => 'Confira os 14 caracteres do CNPJ.',
            'razao_social.required' => 'Informe a razão social da empresa.',
            'creci.required' => 'Informe o número do CRECI.',
            'creci_uf.in' => 'Selecione a UF do registro.',
        ];
    }
  
}
