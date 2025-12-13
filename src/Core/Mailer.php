<?php

declare(strict_types=1);

namespace App\Core;

class Mailer
{
    private array $config;
    private ?string $lastError = null;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function send(string $toEmail, string $subject, string $body): bool
    {
        $this->lastError = null;
        $server = $this->config['smtp_server'] ?? '';
        $port = (int)($this->config['smtp_port'] ?? 587);
        $user = $this->config['smtp_user'] ?? '';
        $password = $this->config['smtp_password'] ?? '';
        $fromEmail = $this->config['from_email'] ?? $user;
        $fromName = $this->config['from_name'] ?? 'MapWeave';

        $socket = @fsockopen($server, $port, $errno, $errstr, 10);
        if (!$socket) {
            $this->lastError = "Не удалось подключиться к SMTP: {$errstr}";
            return false;
        }

        try {
            $this->expect($socket, 220);
            $this->write($socket, "EHLO localhost\r\n");
            $this->expect($socket, 250);

            $this->write($socket, "STARTTLS\r\n");
            $this->expect($socket, 220);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new \RuntimeException('Не удалось установить TLS-соединение.');
            }

            $this->write($socket, "EHLO localhost\r\n");
            $this->expect($socket, 250);

            $this->write($socket, "AUTH LOGIN\r\n");
            $this->expect($socket, 334);
            $this->write($socket, base64_encode($user) . "\r\n");
            $this->expect($socket, 334);
            $this->write($socket, base64_encode($password) . "\r\n");
            $this->expect($socket, 235);

            $this->write($socket, "MAIL FROM:<{$fromEmail}>\r\n");
            $this->expect($socket, 250);
            $this->write($socket, "RCPT TO:<{$toEmail}>\r\n");
            $this->expect($socket, 250);
            $this->write($socket, "DATA\r\n");
            $this->expect($socket, 354);

            $headers = [];
            $headers[] = 'From: ' . $fromName . ' <' . $fromEmail . '>';
            $headers[] = 'To: <' . $toEmail . '>';
            $headers[] = 'Subject: ' . $subject;
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-Type: text/plain; charset=utf-8';
            $headers[] = '';

            $message = implode("\r\n", $headers) . "\r\n" . $body . "\r\n.\r\n";
            $this->writeRaw($socket, $message);
            $this->expect($socket, 250);

            $this->write($socket, "QUIT\r\n");
            fclose($socket);

            return true;
        } catch (\Throwable $e) {
            $this->lastError = $e->getMessage();
            fclose($socket);
            return false;
        }
    }

    private function write($socket, string $data): void
    {
        fwrite($socket, $data);
    }

    private function writeRaw($socket, string $data): void
    {
        fwrite($socket, $data);
    }

    private function expect($socket, int $code): void
    {
        $response = '';
        while ($line = fgets($socket, 515)) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        if ((int)substr($response, 0, 3) !== $code) {
            throw new \RuntimeException("SMTP error: expected {$code}, got {$response}");
        }
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }
}
