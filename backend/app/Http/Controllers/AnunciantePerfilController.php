<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnunciantePerfilRequest;
use App\Services\InfosUsuario\PerfilService;

class AnunciantePerfilController extends Controller
{
    public function __construct(private PerfilService $perfilService) {}

    public function create(AnunciantePerfilRequest $request)
    {
        $this->perfilService->create($request->validated());

        return response()->json(['message' => 'Perfil do anunciante criado com sucesso.'], 201);

    }

}
