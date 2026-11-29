<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Services\Mail\ResendEmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\URL;

class SendEmailVerificationListener implements ShouldQueue
{
    use InteractsWithQueue;

    public string $queue = 'ativar_conta';

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(private readonly ResendEmailService $resendEmailService) {}

    public function handle(UserRegistered $event): void
    {
        $templateId = (string) config('services.resend.ativar_conta_template_id');

        $url = URL::temporarySignedRoute(
            'email.verify',
            now()->addMinutes(1),
            ['id' => $event->user->id, 'hash' => sha1($event->user->email)]
        );

        $dados = ['first_name' => $event->user->name, 'url' => $url];

        $this->resendEmailService->sendEmail(  $event->user->email, $templateId, $dados);
    }
}
