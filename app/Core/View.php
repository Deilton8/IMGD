<?php
namespace App\Core;

class View
{
    private const MODULES_BASE_PATH = '/../Modules/';

    /**
     * Renderiza uma view com os dados fornecidos.
     * Em caso de view não encontrada, tenta renderizar a página de erro.
     */
    public static function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . self::MODULES_BASE_PATH . $view . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
            return;
        }

        // Tentar página de erro 404
        $errorView = __DIR__ . '/../Views/errors/404.php';
        http_response_code(404);

        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo "<h1>404 — Página não encontrada</h1>";
            echo "<p>A view <code>" . htmlspecialchars($view) . "</code> não foi encontrada.</p>";
        }
    }
}
