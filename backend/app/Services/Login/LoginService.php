<?php


namespace App\Services\Login;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class LoginService
{
    /**
     * @param  array{email: string, senha: string}  $dadosLogin
     * @return array{mode: string, user: User, token?: string}
     *
     * @throws AuthenticationException
     * @throws AuthorizationException
     */
    public function login(array $dadosLogin, string $mode = 'web', string $userAgent = ''): array
    {
        $credentials = [
            'email' => $dadosLogin['email'],
            'password' => $dadosLogin['senha'],
        ];

        // Verifico se os dados estão corretos e o usuário existe, porém ainda não abro a sessão, pois preciso verificar se o e-mail foi verificado antes de permitir o login.
        if (! Auth::guard('web')->validate($credentials)) {
            throw new AuthenticationException('Credenciais inválidas.');
        }

       // Busco o usuário pelo e-mail fornecido
        $user = User::where('email', $credentials['email'])->first();

        if (! $user instanceof User) {
            throw new AuthenticationException('Credenciais inválidas.');
        }

        // Verifico se o e-mail do usuário foi verificado antes de permitir o login
        if (! $user->hasVerifiedEmail()) {
            throw new AuthorizationException('Sua conta ainda não foi ativada. Verifique o e-mail de ativação encaminhado no momento que fez o seu cadastro');
        }

        if ($mode === 'token') {
            $tokenName = $userAgent !== '' ? $userAgent : 'mobile';
            $token = $user->createToken($tokenName)->plainTextToken;

            return [
                'mode' => 'token',
                'user' => $user,
                'token' => $token,
            ];
        }

        Auth::guard('web')->login($user);

        return [
            'mode' => 'web',
            'user' => $user,
        ];
    }

    public function logout(?Authenticatable $user): string
    {
        // Retorna token de acesso específico que autenticou a requisição atual do user
        $currentToken = $user?->currentAccessToken();

        // Se veio autenticado com um token persistido no banco (mobile/API)
        if ($currentToken instanceof PersonalAccessToken) {
            $currentToken->delete();
            return 'token';
        }

        // Caso contrário, encerra a sessão stateful (Next.js / cookie)
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        return 'web';
    }
}