<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\Mail\ResendEmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Throwable;

class SendEmailVerificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(private readonly User $user) {
        $this->onQueue('ativar_conta');
    }

    public function handle(ResendEmailService $resendEmailService): void
    {
        if ($this->user->hasVerifiedEmail()) {
            return;
        }

        $templateId = (string) config('services.resend.ativar_conta_template_id');
        $email = (string) $this->user->email;

        $payload = [
            'first_name' => $this->user->name,
            'url' => $this->buildVerificationUrl($email),
        ];

        $resendEmailService->sendEmail($email, $templateId, $payload);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Falha definitiva ao enviar e-mail de ativação de conta.', [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
            'exception' => $exception?->getMessage(),
        ]);
    }

    private function buildVerificationUrl(string $email): string
    {
        $hash = sha1($email);

        $signedApiUrl = URL::signedRoute('email.verify', [
            'id' => $this->user->id,
            'hash' => $hash,
        ]);

        parse_str((string) parse_url($signedApiUrl, PHP_URL_QUERY), $query);

        $frontendUrl = rtrim((string) config('services.frontend_url', 'http://localhost:3000'), '/');

        $params = http_build_query([
            'id' => $this->user->id,
            'hash' => $hash,
            'signature' => $query['signature'] ?? '',
        ]);

        return "{$frontendUrl}/email-verificado?".rawurlencode($params);
    }
}
