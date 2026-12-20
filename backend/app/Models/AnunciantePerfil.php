<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'perfil', 'cpf', 'cnpj', 'razao_social', 'creci', 'creci_uf'])]
class AnunciantePerfil extends Model
{
    protected $table = 'anunciante_perfis';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
