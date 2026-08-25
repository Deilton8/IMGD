<?php
namespace App\Core\Services;

use App\Core\Config;

class EmailService
{
    private const EMAIL_PREFIX = 'recovery_';
    private const EMAIL_LOGFILE = 'emails.log';
    private const LOG_DIRECTORY = '/../../../storage/logs/emails/';

    private array $config;

    public function __construct()
    {
        $this->config = $this->loadConfiguration();
    }

    private function loadConfiguration(): array
    {
        return [
            'from_email' => Config::get('email_from', 'admin@imgd.org.mz'),
            'from_name' => Config::get('email_from_name', 'Painel Administrativo'),
            'use_file_log' => filter_var(Config::get('email_use_file_log', true), FILTER_VALIDATE_BOOLEAN),
            'smtp_host' => Config::get('smtp_host', ''),
            'smtp_port' => (int) Config::get('smtp_port', 587),
            'smtp_username' => Config::get('smtp_username', ''),
            'smtp_password' => Config::get('smtp_password', ''),
            'smtp_secure' => Config::get('smtp_secure', 'tls'),
            'use_smtp' => filter_var(Config::get('email_use_smtp', false), FILTER_VALIDATE_BOOLEAN),
        ];
    }

    public function sendRecoveryEmail(string $to, string $link): bool
    {
        // Guarda sempre uma cópia local quando o registo em arquivo está ativo,
        // independentemente do envio real ter sucesso ou não (útil para depuração).
        if ($this->config['use_file_log']) {
            $this->saveEmailToFile($to, $link);
        }

        return $this->config['use_smtp']
            ? $this->sendEmailViaSMTP($to, $link)
            : $this->sendEmailViaMail($to, $link);
    }

    private function sendEmailViaMail(string $to, string $link): bool
    {
        $subject = "Redefinição de Senha - Painel Administrativo";
        $message = $this->createEmailTemplate($link);
        $headers = $this->createEmailHeaders();

        try {
            $result = mail($to, $subject, $message, $headers);
            if (!$result) {
                error_log("Falha ao enviar email via mail() para: {$to}");
                return $this->saveEmailToFile($to, $link);
            }
            return $result;
        } catch (\Exception $exception) {
            error_log("Erro ao enviar email: " . $exception->getMessage());
            return $this->saveEmailToFile($to, $link);
        }
    }

    private function sendEmailViaSMTP(string $to, string $link): bool
    {
        if (empty($this->config['smtp_host']) || empty($this->config['smtp_username'])) {
            error_log("Configurações SMTP incompletas. A usar mail() nativo como alternativa.");
            return $this->sendEmailViaMail($to, $link);
        }

        try {
            $mailer = new SmtpMailer(
                $this->config['smtp_host'],
                $this->config['smtp_port'],
                $this->config['smtp_username'],
                $this->config['smtp_password'],
                $this->config['smtp_secure']
            );

            $mailer->send(
                $this->config['from_email'],
                $this->config['from_name'],
                $to,
                "Redefinição de Senha - Painel Administrativo",
                $this->createEmailTemplate($link)
            );

            return true;
        } catch (\Throwable $exception) {
            error_log("Erro ao enviar email via SMTP: " . $exception->getMessage());
            return $this->sendEmailViaMail($to, $link);
        }
    }

    private function createEmailTemplate(string $link): string
    {
        // Mantém o mesmo template HTML...
        $currentYear = date('Y');
        return <<<HTML
        <!DOCTYPE html>
        <html lang='pt-BR'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Redefinição de Senha</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    background-color: #f4f4f4;
                    margin: 0;
                    padding: 20px;
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    background: white;
                    border-radius: 10px;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                    overflow: hidden;
                }
                .header { 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 30px;
                    text-align: center;
                }
                .content { 
                    padding: 30px;
                }
                .button { 
                    display: inline-block;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 12px 24px;
                    text-decoration: none;
                    border-radius: 5px;
                    font-weight: bold;
                    margin: 20px 0;
                }
                .footer { 
                    background: #f8f9fa;
                    padding: 20px;
                    text-align: center;
                    color: #666;
                    font-size: 12px;
                }
                .warning {
                    background: #fff3cd;
                    border: 1px solid #ffeaa7;
                    border-radius: 5px;
                    padding: 15px;
                    margin: 20px 0;
                    color: #856404;
                }
                .link-box {
                    word-break: break-all;
                    background: #f8f9fa;
                    padding: 15px;
                    border-radius: 5px;
                    border: 1px solid #ddd;
                    font-family: monospace;
                    font-size: 12px;
                    margin: 15px 0;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🔐 Redefinição de Senha</h1>
                    <p>Painel Administrativo</p>
                </div>
                
                <div class='content'>
                    <h2>Olá,</h2>
                    <p>Você solicitou a redefinição de sua senha no <strong>Painel Administrativo</strong>.</p>
                    <p>Clique no botão abaixo para criar uma nova senha:</p>
                    
                    <div style='text-align: center;'>
                        <a href='{$link}' class='button' style='color: white; text-decoration: none;'>Redefinir Minha Senha</a>
                    </div>
                    
                    <div class='warning'>
                        <strong>⚠️ Importante:</strong> Este link expira em 2 horas. 
                        Se você não solicitou esta redefinição, ignore este e-mail.
                    </div>
                    
                    <p>Se o botão não funcionar, copie e cole o link abaixo no seu navegador:</p>
                    <div class='link-box'>{$link}</div>
                </div>
                
                <div class='footer'>
                    <p>Este é um e-mail automático, por favor não responda.</p>
                    <p>© {$currentYear} Painel Administrativo. Todos os direitos reservados.</p>
                </div>
            </div>
        </body>
        </html>
        HTML;
    }

    private function createEmailHeaders(): string
    {
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$this->config['from_name']} <{$this->config['from_email']}>\r\n";
        $headers .= "Reply-To: {$this->config['from_email']}\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        $headers .= "X-Priority: 1 (Highest)\r\n";
        $headers .= "Importance: High\r\n";

        return $headers;
    }

    private function saveEmailToFile(string $to, string $link): bool
    {
        try {
            $logDirectory = __DIR__ . self::LOG_DIRECTORY;
            $this->ensureLogDirectoryExists($logDirectory);

            $timestamp = date('Y-m-d_H-i-s');
            $filename = $logDirectory . self::EMAIL_PREFIX . "{$timestamp}.html";

            $content = $this->createEmailTemplate($link);
            $logInfo = $this->createLogInfo($to, $link, $timestamp);

            file_put_contents($filename, $logInfo . $content);
            $this->appendToTextLog($logDirectory, $to, $link, $timestamp);

            return true;
        } catch (\Exception $exception) {
            error_log("Erro ao salvar email em arquivo: " . $exception->getMessage());
            return false;
        }
    }

    private function ensureLogDirectoryExists(string $directory): void
    {
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }

    private function createLogInfo(string $to, string $link, string $timestamp): string
    {
        return "<!--\n" .
            "Email para: {$to}\n" .
            "Data: " . date('d/m/Y H:i:s') . "\n" .
            "Link: {$link}\n" .
            "De: {$this->config['from_email']}\n" .
            "SMTP: " . ($this->config['use_smtp'] ? 'Sim' : 'Não') . "\n" .
            "-->\n\n";
    }

    private function appendToTextLog(string $directory, string $to, string $link, string $timestamp): void
    {
        $logEntry = "[" . date('Y-m-d H:i:s') . "] Email de recuperação para: {$to}\n" .
            "De: {$this->config['from_email']}\n" .
            "Link: {$link}\n" .
            "Arquivo: " . self::EMAIL_PREFIX . "{$timestamp}.html\n" .
            "SMTP: " . ($this->config['use_smtp'] ? 'Sim' : 'Não') . "\n" .
            "----------------------------------------\n";

        file_put_contents($directory . self::EMAIL_LOGFILE, $logEntry, FILE_APPEND);
    }

    public function getEmailConfig(): array
    {
        return [
            'from_email' => $this->config['from_email'],
            'from_name' => $this->config['from_name'],
            'use_file_log' => $this->config['use_file_log'],
            'use_smtp' => $this->config['use_smtp'],
            'smtp_configured' => !empty($this->config['smtp_host']),
        ];
    }
}