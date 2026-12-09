<?php

namespace App\Services\Login;

use App\Jobs\SendEmailVerificationJob;
use App\Jobs\SendResetEmailJob;
use App\Models\User;
use App\Services\Mail\ResendEmailService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;

class LoginService
{
    public function __construct(private ResendEmailService $resendEmailService) {}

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

        // Verifico se os dados estão corretos e o usuário existe, porém ainda não abro a sessão,
        // pois preciso verificar se o e-mail foi verificado antes de permitir o login.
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
            $this->handleUnverifiedEmail($user);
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

    /**
     * @throws AuthorizationException
     *                                Eu reenvio o e-mail de verificação apenas uma vez por dia, para evitar spam e abuso. Se o usuário tentar reenviar mais de uma vez no mesmo dia, ele receberá uma mensagem informando que o limite diário foi atingido.
     */
    private function handleUnverifiedEmail(User $user): void
    {
        $dailyCacheKey = "resend_verification_email:user:{$user->id}:".now()->toDateString();

        // Se já houve reenvio hoje, não dispara novo job e informa o limite diário
        if (Cache::has($dailyCacheKey)) {
            throw new AuthorizationException(
                'Sua conta ainda não foi ativada. O reenvio do e-mail de ativação é permitido apenas uma vez por dia; confira sua caixa de entrada ou spam.'
            );
        }

        // Se a conta foi criada hoje, pede para procurar o e-mail enviado hoje
        if ($user->created_at?->isToday()) {
            Cache::put($dailyCacheKey, true, now()->endOfDay());
            SendEmailVerificationJob::dispatch($user);

            throw new AuthorizationException(
                'Sua conta foi criada hoje e ainda não foi ativada. Procure o e-mail de ativação enviado hoje (também disparamos um reenvio para garantir).'
            );
        }

        // Conta antiga não ativada: registra o reenvio do dia e despacha o job
        Cache::put($dailyCacheKey, true, now()->endOfDay());
        SendEmailVerificationJob::dispatch($user);

        throw new AuthorizationException(
            'Sua conta ainda não foi ativada. Enviamos um novo e-mail de ativação; lembre-se de que só é permitido reenviar uma vez por dia.'
        );
    }

    public function logout(?User $user): string
    {
        $currentToken = $user?->currentAccessToken();

        if ($currentToken instanceof PersonalAccessToken) {
            $currentToken->delete();

            return 'token';
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        return 'web';
    }

    public function redefinirSenha(string $email): void
    {
        $user = User::where('email', $email)->first();

        if ($user instanceof User) {
            SendResetEmailJob::dispatch($user);
        }
    }
}
