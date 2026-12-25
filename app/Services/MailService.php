<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Configurable contact notification mailer.
 * Never throws or blocks MySQL persistence when SMTP is unconfigured.
 */
final class MailService
{
    private array $config;

    public function __construct(array $mailConfig)
    {
        $this->config = $mailConfig;
    }

    public function sendContactNotification(array $messageData): bool
    {
        if (empty($this->config['enabled'])) {
            return false;
        }

        $to = (string) ($this->config['to_address'] ?? '');
        $from = (string) ($this->config['from_address'] ?? '');
        if ($to === '' || $from === '') {
            return false;
        }

        $subject = '[Portfolio Contact] ' . preg_replace('/[\r\n]+/', ' ', (string) ($messageData['subject'] ?? 'New Message'));
        $body = sprintf(
            "New portfolio contact message:\n\nName: %s\nEmail: %s\nSubject: %s\n\nMessage:\n%s\n",
            $messageData['name'] ?? '',
            $messageData['email'] ?? '',
            $messageData['subject'] ?? '',
            $messageData['message'] ?? ''
        );

        $headers = [
            'From: ' . ($this->config['from_name'] ?? 'Portfolio') . ' <' . $from . '>',
            'Reply-To: ' . preg_replace('/[\r\n]+/', '', (string) ($messageData['email'] ?? $from)),
            'Content-Type: text/plain; charset=UTF-8',
            'X-Mailer: PHP/' . PHP_VERSION,
        ];

        $sent = @mail($to, $subject, $body, implode("\r\n", $headers));
        if (!$sent) {
            Logger::log('WARNING', 'Mail notification could not be dispatched; message safely persisted in DB.');
        }

        return $sent;
    }
}
