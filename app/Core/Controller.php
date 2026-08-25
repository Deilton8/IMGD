<?php
namespace App\Core;

abstract class Controller
{
    /**
     * Carrega uma view com os dados fornecidos (método de instância alternativo ao estático View::render)
     */
    protected function view(string $path, array $data = []): void
    {
        View::render($path, $data);
    }

    /**
     * Redireciona para uma URL com código HTTP
     */
    protected function redirect(string $url, int $code = 302): never
    {
        http_response_code($code);
        header("Location: {$url}");
        exit;
    }

    /**
     * Define uma mensagem flash na sessão
     */
    protected function flash(string $message, string $type = 'success'): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'] = [$type => $message];
    }

    /**
     * Resposta JSON para APIs internas
     */
    protected function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Inicia a sessão com cookies protegidos (HttpOnly, SameSite=Strict e
     * Secure quando em HTTPS). Usar sempre este método em vez de session_start()
     * direto garante que toda a área administrativa tem a mesma proteção,
     * mesmo em controllers que nunca passam pelo fluxo de login.
     */
    protected function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'cookie_httponly' => true,
                'cookie_samesite' => 'Strict'
            ]);
        }
    }

    /**
     * Verifica autenticação e redireciona se não autenticado
     */
    protected function requireAuth(): void
    {
        $this->startSecureSession();
        if (empty($_SESSION['usuario'])) {
            $this->redirect('/admin/login');
        }
    }
}
