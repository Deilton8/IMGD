<?php
namespace App\Modules\Contato\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Modules\Contato\Models\Mensagem;

class ContatoController extends Controller
{
    private const LISTA_TITLE = "Mensagens de Contato";
    private const VISUALIZAR_TITLE = "Visualizar Mensagem";
    private const MAX_MENSAGENS_LISTADAS = 1000;

    private Mensagem $mensagemModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->mensagemModel = new Mensagem();
    }

    public function index(): void
    {
        try {
            $mensagens = $this->mensagemModel->getAll(self::MAX_MENSAGENS_LISTADAS);
            $stats = $this->mensagemModel->getStats();

            View::render("Contato/Views/admin/index", [
                'mensagens' => $mensagens,
                'stats' => $stats,
                'title' => self::LISTA_TITLE
            ]);
        } catch (\Exception $exception) {
            $this->handleError($exception->getMessage(), '/admin/contato');
        }
    }

    public function show(int $id): void
    {
        try {
            $mensagem = $this->mensagemModel->findById($id);

            if (!$mensagem) {
                throw new \Exception("Mensagem não encontrada.");
            }

            if (empty($mensagem['lida'])) {
                $this->mensagemModel->markAsRead($id);
                $mensagem['lida'] = 1;
            }

            View::render("Contato/Views/admin/show", [
                'mensagem' => $mensagem,
                'title' => self::VISUALIZAR_TITLE
            ]);
        } catch (\Exception $exception) {
            $this->handleError($exception->getMessage(), '/admin/contato');
        }
    }

    public function delete(int $id): void
    {
        try {
            $this->mensagemModel->delete($id);
            $this->flash("Mensagem removida com sucesso.", 'success');
        } catch (\Exception $exception) {
            $this->flash($exception->getMessage(), 'error');
        }

        header("Location: /admin/contato");
        exit;
    }

    private function handleError(string $message, string $redirectUrl): void
    {
        $this->flash($message, 'error');
        header("Location: {$redirectUrl}");
        exit;
    }
}