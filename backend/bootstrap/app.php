<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Habilito a autenticação via sessão e cookies para minha SPA.
        $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $isApiRequest = static fn (Request $request): bool => $request->is('api/*') || $request->expectsJson();

        // Garante que toda requisição da API ou que espera JSON receba resposta JSON
        $exceptions->shouldRenderJsonWhen($isApiRequest);

        //  Erro de assinatura de URL inválida ou expirada
        $exceptions->render(function (InvalidSignatureException $exception, Request $request) use ($isApiRequest) {
            if ($request->routeIs('email.verify')) {
                $expires = (int) $request->query('expires', 0);
                $isExpired = $expires > 0 && now()->timestamp > $expires;

                return response()->json([
                    'message' => $isExpired
                        ? 'O link de verificação de e-mail expirou.'
                        : 'O link de verificação de e-mail é inválido.',
                    'code' => $isExpired ? 'VERIFICATION_LINK_EXPIRED' : 'INVALID_VERIFICATION_SIGNATURE',
                    'status' => $isExpired ? 'expirado' : 'invalido',
                ], 403);
            }

            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Este link é inválido ou já expirou. Solicite um novo link para continuar.',
                    'code' => 'INVALID_SIGNATURE',
                ], 403);
            }

            return null;
        });

        //  Erro de Rate Limit / Excesso de tentativas (HTTP 429)
        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Muitas tentativas seguidas. Aguarde alguns minutos antes de tentar novamente.',
                    'code' => 'TOO_MANY_ATTEMPTS',
                ], 429);
            }

            return null;
        });

        // Erro de autenticação / token inválido ou expirado (HTTP 401)
        $exceptions->render(function (AuthenticationException $exception, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Não autenticado. Faça login ou envie um token válido para continuar.',
                    'code' => 'UNAUTHENTICATED',
                ], 401);
            }

            return null;
        });

        // Erro de autorização / permissão (HTTP 403)
        $exceptions->render(function (AuthorizationException $exception, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                $message = $exception->getMessage();
                $isEnglishDefault = $message === '' || str_starts_with($message, 'This action is unauthorized');

                return response()->json([
                    'message' => $isEnglishDefault
                        ? 'Você não tem permissão para executar esta ação.'
                        : $message,
                    'code' => 'FORBIDDEN',
                ], 403);
            }

            return null;
        });

        // Erro de validação de campos (HTTP 422)
        $exceptions->render(function (ValidationException $exception, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Os dados enviados são inválidos.',
                    'code' => 'VALIDATION_ERROR',
                    'errors' => $exception->errors(),
                ], $exception->status);
            }

            return null;
        });

        // Rota ou registro não encontrado (HTTP 404)
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Recurso não encontrado.',
                    'code' => 'NOT_FOUND',
                ], 404);
            }

            return null;
        });

        // Método HTTP não permitido (HTTP 405)
        $exceptions->render(function (MethodNotAllowedHttpException $exception, Request $request) use ($isApiRequest) {
            if ($isApiRequest($request)) {
                return response()->json([
                    'message' => 'Método HTTP não permitido para esta rota.',
                    'code' => 'METHOD_NOT_ALLOWED',
                ], 405);
            }

            return null;
        });

        // Outras exceções HTTP ou erros internos inesperados em JSON
        $exceptions->render(function (Throwable $exception, Request $request) use ($isApiRequest) {
            if (! $isApiRequest($request)) {
                return null;
            }

            if ($exception instanceof HttpExceptionInterface) {
                $status = $exception->getStatusCode();
                $rawMessage = trim($exception->getMessage());

                $defaultMessages = [
                    400 => 'Requisição inválida.',
                    401 => 'Não autenticado. Faça login ou envie um token válido para continuar.',
                    403 => 'Você não tem permissão para executar esta ação.',
                    404 => 'Recurso não encontrado.',
                    405 => 'Método HTTP não permitido para esta rota.',
                    419 => 'Sessão expirada. Atualize a página e tente novamente.',
                    422 => 'Os dados enviados são inválidos.',
                    429 => 'Muitas tentativas seguidas. Aguarde alguns minutos antes de tentar novamente.',
                    503 => 'Serviço temporariamente indisponível.',
                ];

                $looksEnglish = $rawMessage === ''
                    || preg_match('/\b(unauthenticated|unauthorized|not found|method not allowed|too many attempts|server error|service unavailable|forbidden|bad request|page expired)\b/i', $rawMessage) === 1;

                return response()->json([
                    'message' => $looksEnglish
                        ? ($defaultMessages[$status] ?? 'Não foi possível concluir a requisição.')
                        : $rawMessage,
                    'code' => 'HTTP_ERROR',
                ], $status);
            }

            return response()->json([
                'message' => app()->hasDebugModeEnabled()
                    ? $exception->getMessage()
                    : 'Erro interno no servidor. Tente novamente mais tarde.',
                'code' => 'INTERNAL_SERVER_ERROR',
            ], 500);
        });
    })->create();
