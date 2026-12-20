<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnunciantePerfilRequest;
use App\Services\InfosUsuario\PerfilService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnunciantePerfilController extends Controller
{
    public function __construct(private PerfilService $perfilService) {}

    public function store(AnunciantePerfilRequest $request): JsonResponse
    {

        $this->perfilService->createPerfil($request->user(), $request->validated());

        return response()->json(['message' => 'Perfil do anunciante criado com sucesso.'], 201);

    }

    public function show(Request $request): JsonResponse
    {
        $perfil = $this->perfilService->buscarPerfil($request->user());

        if ($perfil === null) {
            return response()->json(['message' => 'Perfil do anunciante não encontrado.'], 404);
        }

        return response()->json($perfil);
    }
}
