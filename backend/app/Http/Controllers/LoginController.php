<?php

namespace App\Http\Controllers;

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

    public function redefinirSenha(RedefinirSenhaRequest $request): JsonResponse
    {
        $this->loginService->redefinirSenha( $request->email);

        return response()->json([
            'message' => 'Se o e-mail estiver cadastrado, você receberá instruções para redefinir sua senha.',
        ]);
    }
}
