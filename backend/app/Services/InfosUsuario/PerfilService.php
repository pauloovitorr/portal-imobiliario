<?php

namespace App\Services\InfosUsuario;

use App\Models\AnunciantePerfil;
use App\Models\User;

class PerfilService
{
    public function createPerfil(User $user, array $dados): void
    {
        $user->perfilAnunciante()->create($this->payloadNormalizado($dados));
    }

    private function payloadNormalizado(array $dados): array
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

    public function buscarPerfil(User $user): ?AnunciantePerfil
{
    return $user->perfilAnunciante()->first();
}

}
