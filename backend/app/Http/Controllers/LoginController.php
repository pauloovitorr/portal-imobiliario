<?php

namespace App\Http\Controllers;

use App\Http\Requests\LinkRedefinirSenhaRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RedefinirSenhaRequest;
use App\Http\Resources\UserResource;
use App\Services\Login\LoginService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(private LoginService $loginService) {}

    public function Login(LoginRequest $request)
    {
        $dados_login = $request->validated();
        $mode = (string) $request->header('X-Mode', 'web');
        $userAgent = $request->userAgent();

        $login = $this->loginService->login($dados_login, $mode, $userAgent);

        return UserResource::make($login['user'])
            ->additional([
                'mode' => $login['mode'],
                'token' => $login['token'] ?? null,
            ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $authType = $this->loginService->logout($request->user());

        if ($authType === 'web' && $request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'message' => 'Logout realizado com sucesso.',
        ]);
    }

    public function linkRedefinirSenha(LinkRedefinirSenhaRequest $request): JsonResponse
    {
        $this->loginService->linkRedefinirSenha($request->email);

        return response()->json([
            'message' => 'Se o e-mail estiver cadastrado, você receberá instruções para redefinir sua senha no e-mail informado.',
        ]);
    }

    public function validarLinkRedefinirSenha(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'hash' => ['required', 'string'],
        ]);

        if (! $this->loginService->validarLinkRedefinirSenha($dados['hash'])) {
            return response()->json([
                'valido' => false,
                'motivo' => 'O link é inválido ou expirou.',
            ], 422);
        }

        return response()->json(['valido' => true]);
    }

    public function redefinirSenha(RedefinirSenhaRequest $request): JsonResponse
    {
        $dados = $request->validated();

        $this->loginService->redefinirSenha($dados['senha'], $dados['hash']);

        return response()->json([
            'message' => 'Senha redefinida com sucesso.',
        ]);
    }
}
