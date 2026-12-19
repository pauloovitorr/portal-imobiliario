<?php

namespace App\Services\InfosUsuario;

use App\Models\AnunciantePerfil;

class PerfilService
{
    public function create(array $data)
    {

        try {
            $payload = $this->payloadNormalizado($data);
            AnunciantePerfil::create($payload);

        } catch (\Exception $e) {
            throw new \Exception('Erro ao criar o perfil do anunciante: '.$e->getMessage());
        }

    }

    public function payloadNormalizado(array $dados): array
    {

        $perfil = $dados['perfil'];

        return [
            'perfil' => $perfil,
            'cpf' => $perfil === 'empresa' ? null : ($dados['cpf'] ?? null),
            'cnpj' => $perfil === 'empresa' ? ($dados['cnpj'] ?? null) : null,
            'razao_social' => $perfil === 'empresa' ? ($dados['razao_social'] ?? null) : null,
            'creci' => $perfil === 'proprietario' ? null : ($dados['creci'] ?? null),
            'creci_uf' => $perfil === 'proprietario' ? null : ($dados['creci_uf'] ?? null),
        ];
    }
}
