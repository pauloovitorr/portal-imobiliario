<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            EnsureFrontendRequestsAreStateful::class, // Adiciona o middleware do Sanctum para autenticação de API
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        //  Erro de Assinatura de URL Inválida ou Expirada (HTTP 403)
        $exceptions->render(function (InvalidSignatureException $exception, Request $request) {

            if ($request->routeIs('email.verify')) {
                $expires = (int) $request->query('expires', 0);
                $isExpired = $expires > 0 && now()->timestamp > $expires;

                return response()->json([
                    'message' => $isExpired
                        ? 'O link de verificação de e-mail expirou.'
                        : 'O link de verificação de e-mail é inválido.',
                    'code' => $isExpired ? 'VERIFICATION_LINK_EXPIRED' : 'INVALID_VERIFICATION_SIGNATURE',
                    'status' => $isExpired ? 'expirado' : 'invalido',
                ], 422);
            }

            // Para qualquer outra rota assinada na API, devolve JSON
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Este link é inválido ou já expirou. Solicite um novo link para continuar.',
                    'code' => 'INVALID_SIGNATURE',
                ], 403);
            }

            return null;
        });

        // Erro de Rate Limit / Excesso de Tentativas (HTTP 429)
        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {

            if ($request->is('api/*') || $request->expectsJson()) {

                return response()->json([
                    'message' => 'Muitas tentativas seguidas. Aguarde alguns minutos antes de tentar novamente.',
                    'code' => 'TOO_MANY_ATTEMPTS',
                ], 429);

            }

            return null;
        });

        //  Erro de Autenticação / Token Inválido do Sanctum (HTTP 401)
        $exceptions->render(function (AuthenticationException $exception, Request $request) {

            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Não autenticado. Faça login ou envie um token válido para continuar.',
                    'code' => 'UNAUTHENTICATED',
                ], 401);
            }

            return null;
        });

        // 4. Garante que qualquer outro erro na API seja renderizado como JSON
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
