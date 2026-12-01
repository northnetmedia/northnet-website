<?php
declare(strict_types=1);

/**
 * Sends email through the SMTP2GO HTTP API (https://developers.smtp2go.com/).
 * In local dev (MAIL_DRIVER=log) messages are written to storage/logs/mail.log instead.
 */
final class Mailer
{
    /**
     * @param string[] $to
     */
    public static function send(array $to, string $subject, string $html, string $text, ?string $replyTo = null): bool
    {
        $cfg = Config::get('mail');
        $sender = sprintf('%s <%s>', $cfg['from_name'], $cfg['from']);

        if ($cfg['driver'] !== 'smtp2go') {
            $log = sprintf(
                "[%s] TO: %s | REPLY-TO: %s | SUBJECT: %s\n%s\n%s\n",
                date('c'), implode(', ', $to), $replyTo ?? '-', $subject, $text, str_repeat('-', 70)
            );
            file_put_contents(STORAGE_PATH . '/logs/mail.log', $log, FILE_APPEND | LOCK_EX);
            return true;
        }

        if ($cfg['smtp2go_key'] === '') {
            error_log('Mailer: SMTP2GO_API_KEY is not set');
            return false;
        }

        $payload = [
            'sender'    => $sender,
            'to'        => array_values($to),
            'subject'   => $subject,
            'html_body' => $html,
            'text_body' => $text,
        ];
        if ($replyTo) {
            $payload['custom_headers'] = [['header' => 'Reply-To', 'value' => $replyTo]];
        }

        $ch = curl_init('https://api.smtp2go.com/v3/email/send');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'X-Smtp2go-Api-Key: ' . $cfg['smtp2go_key'],
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);
        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        $json = is_string($response) ? json_decode($response, true) : null;
        $ok = $status === 200 && (($json['data']['succeeded'] ?? 0) >= 1);
        if (!$ok) {
            error_log("Mailer: SMTP2GO send failed (HTTP $status) $error " . (is_string($response) ? substr($response, 0, 500) : ''));
        }
        return $ok;
    }
}
