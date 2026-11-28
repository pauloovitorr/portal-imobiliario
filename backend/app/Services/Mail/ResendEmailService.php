<?php

namespace App\Services\Mail;

use App\Models\User;
use Resend;
use RuntimeException;

class ResendEmailService
{
    public  function sendVerificationEmail(User $user, string $url): void
    {
        $apiKey = (string) config('services.resend.key');
        $templateId = (string) config('services.resend.welcome_template_id');
        $fromAddress = (string) config('mail.from.address');
        $fromName = (string) config('mail.from.name');

        if ($apiKey === '' || $templateId === '') {
            throw new RuntimeException('Configurações do Resend ausentes.');
        }

        if ($fromAddress === '') {
            throw new RuntimeException('Endereço MAIL_FROM_ADDRESS não configurado.');
        }

        $from = $fromName !== '' ? sprintf('%s <%s>', $fromName, $fromAddress) : $fromAddress;

        $resend = Resend::client($apiKey);

        $resend->emails->send([
            'from' => $from,
            'to' => [$user->email],
            'template' => [
                'id' => $templateId,
                'variables' => [
                    'first_name' => $user->name,
                    'url' => $url,
                ],
            ],
        ]);
    }
}