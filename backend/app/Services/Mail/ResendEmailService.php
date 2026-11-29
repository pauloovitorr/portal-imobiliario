<?php

namespace App\Services\Mail;

use Resend;
use RuntimeException;

class ResendEmailService
{
    /**
     * @param  array<string, mixed>  $variaveis
     */
    public function sendEmail(string $destinatario, string $templateId, array $variaveis = []): void
    {
        $chaveApi = (string) config('services.resend.key');
        $emailRemetente = (string) config('mail.from.address');
        $nomeRemetente = (string) config('mail.from.name');

        if ($chaveApi === '' || $templateId === '') {
            throw new RuntimeException('Configurações do Resend ausentes.');
        }

        if ($emailRemetente === '') {
            throw new RuntimeException('Endereço MAIL_FROM_ADDRESS não configurado.');
        }

        $remetente = $nomeRemetente !== ''
            ? sprintf('%s <%s>', $nomeRemetente, $emailRemetente)
            : $emailRemetente;

        $dados = [
            'from' => $remetente,
            'to' => $destinatario,
            'template' => [
                'id' => $templateId,
            ],
        ];

        if ($variaveis !== []) {
            $dados['template']['variables'] = $variaveis;
        }

        Resend::client($chaveApi)->emails->send($dados);
    }
}