<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\Mail\ResendEmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendResetEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(private readonly User $user, private readonly string $token)
    {
        $this->onQueue('ativar_conta');
    }

    public function handle(ResendEmailService $resendEmailService): void
    {
        $frontendUrl = rtrim((string) config('services.frontend_url', 'http://localhost:3000'), '/');
        $templateId = (string) config('services.resend.password_reset_template_id');
        $nome = (string) $this->user->name;
        $email = (string) $this->user->email;

        $hash = Crypt::encryptString(json_encode([
            'email' => $email,
            'token' => $this->token,
        ], JSON_THROW_ON_ERROR));

        $urlRedefinirSenha = "{$frontendUrl}/redefinir-senha?hash=".rawurlencode($hash);

        $payload = [
            'first_name' => $nome,
            'url' => $urlRedefinirSenha,
        ];

        $resendEmailService->sendEmail($email, $templateId, $payload);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Falha definitiva ao enviar e-mail de redefinição de senha.', [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
            'exception' => $exception?->getMessage(),
        ]);
    }
}
