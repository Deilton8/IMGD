<?php
namespace App\Core\Services;

use RuntimeException;

/**
 * Cliente SMTP minimalista, sem dependências externas.
 *
 * Implementa apenas o necessário para autenticar e enviar um e-mail simples:
 * EHLO, STARTTLS (RFC 3207), AUTH LOGIN e MAIL FROM/RCPT TO/DATA (RFC 5321).
 *
 * O código anterior apenas chamava ini_set('SMTP', ...) antes de mail(),
 * o que não tem qualquer efeito em Linux (essas diretivas só são lidas pelo
 * SAPI de Windows) — na prática, nenhum e-mail chegava a ser autenticado ou
 * entregue via SMTP. Esta classe fala o protocolo diretamente através de um
 * socket, como o próprio código antigo sugeria nos comentários.
 */
class SmtpMailer
{
    private const CONNECT_TIMEOUT_SECONDS  = 15;
    private const RESPONSE_TIMEOUT_SECONDS = 15;

    /** @var resource|null */
    private $connection = null;

    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $username,
        private readonly string $password,
        private readonly string $secureMode = 'tls'
    ) {
    }

    /**
     * Envia um e-mail HTML. Lança RuntimeException com uma mensagem
     * descritiva se qualquer etapa do protocolo falhar.
     */
    public function send(string $fromEmail, string $fromName, string $toEmail, string $subject, string $htmlBody): void
    {
        try {
            $this->openConnection();
            $localDomain = $this->resolveLocalDomain();

            $this->sendCommand("EHLO {$localDomain}", [250]);

            if ($this->secureMode === 'tls') {
                $this->sendCommand("STARTTLS", [220]);
                $this->upgradeToTls();
                // Após o STARTTLS a ligação é renegociada; o EHLO deve repetir-se (RFC 3207).
                $this->sendCommand("EHLO {$localDomain}", [250]);
            }

            if ($this->username !== '') {
                $this->authenticate();
            }

            $this->sendCommand("MAIL FROM:<{$fromEmail}>", [250]);
            $this->sendCommand("RCPT TO:<{$toEmail}>", [250, 251]);
            $this->sendCommand("DATA", [354]);

            $message = $this->buildMimeMessage($fromEmail, $fromName, $toEmail, $subject, $htmlBody);
            $this->writeRaw($message . "\r\n.\r\n");
            $this->readResponse([250]);

            $this->sendCommand("QUIT", [221], allowFailure: true);
        } finally {
            $this->closeConnection();
        }
    }

    private function openConnection(): void
    {
        $transport = $this->secureMode === 'ssl' ? 'ssl://' : '';
        $target = "{$transport}{$this->host}:{$this->port}";

        $errorCode = 0;
        $errorMessage = '';
        $this->connection = @stream_socket_client(
            $target,
            $errorCode,
            $errorMessage,
            self::CONNECT_TIMEOUT_SECONDS
        );

        if ($this->connection === false) {
            throw new RuntimeException("Não foi possível ligar a {$this->host}:{$this->port} ({$errorMessage})");
        }

        stream_set_timeout($this->connection, self::RESPONSE_TIMEOUT_SECONDS);

        // Linha de saudação inicial do servidor (código 220).
        $this->readResponse([220]);
    }

    private function upgradeToTls(): void
    {
        $cryptoMethod = STREAM_CRYPTO_METHOD_TLS_CLIENT
            | STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT
            | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;

        if (!@stream_socket_enable_crypto($this->connection, true, $cryptoMethod)) {
            throw new RuntimeException("Falha ao negociar TLS com o servidor SMTP.");
        }
    }

    private function authenticate(): void
    {
        $this->sendCommand("AUTH LOGIN", [334]);
        $this->sendCommand(base64_encode($this->username), [334]);
        $this->sendCommand(base64_encode($this->password), [235]);
    }

    private function sendCommand(string $command, array $expectedCodes, bool $allowFailure = false): string
    {
        $this->writeRaw($command . "\r\n");

        try {
            return $this->readResponse($expectedCodes);
        } catch (RuntimeException $exception) {
            if ($allowFailure) {
                return '';
            }
            throw $exception;
        }
    }

    private function writeRaw(string $data): void
    {
        if (@fwrite($this->connection, $data) === false) {
            throw new RuntimeException("Falha ao escrever no socket SMTP.");
        }
    }

    private function readResponse(array $expectedCodes): string
    {
        $response = '';

        do {
            $line = @fgets($this->connection, 515);
            if ($line === false) {
                throw new RuntimeException("Ligação SMTP interrompida a aguardar resposta do servidor.");
            }
            $response .= $line;
            // Linhas de continuação usam "250-"; a última linha usa "250 " (com espaço).
            $isLastLine = isset($line[3]) && $line[3] === ' ';
        } while (!$isLastLine);

        $code = (int) substr($response, 0, 3);

        if (!in_array($code, $expectedCodes, true)) {
            throw new RuntimeException("Resposta SMTP inesperada: " . trim($response));
        }

        return $response;
    }

    private function resolveLocalDomain(): string
    {
        $host = $_SERVER['SERVER_NAME'] ?? $_SERVER['HTTP_HOST'] ?? gethostname();
        if (!$host) {
            return 'localhost';
        }
        // EHLO exige um domínio/endereço válido, sem porta nem caracteres inválidos.
        $host = preg_replace('/:\d+$/', '', $host);
        return preg_replace('/[^a-zA-Z0-9.\-]/', '', $host) ?: 'localhost';
    }

    private function buildMimeMessage(
        string $fromEmail,
        string $fromName,
        string $toEmail,
        string $subject,
        string $htmlBody
    ): string {
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';

        // "Dot-stuffing": linhas que começam por "." têm de ser duplicadas (RFC 5321 §4.5.2),
        // caso contrário o servidor interpretaria uma dessas linhas como fim dos dados.
        $stuffedBody = preg_replace('/^\./m', '..', $htmlBody);

        $headers = [
            'Date: ' . date('r'),
            "From: {$encodedFromName} <{$fromEmail}>",
            "To: <{$toEmail}>",
            "Subject: {$encodedSubject}",
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];

        return implode("\r\n", $headers) . "\r\n\r\n" . $stuffedBody;
    }

    private function closeConnection(): void
    {
        if (is_resource($this->connection)) {
            fclose($this->connection);
        }
        $this->connection = null;
    }
}
