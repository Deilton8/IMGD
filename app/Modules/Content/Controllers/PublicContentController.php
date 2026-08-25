<?php
namespace App\Modules\Content\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Modules\Content\Models\Content;

class PublicContentController extends Controller
{
    private const DEFAULT_PER_PAGE = 9;

    private Content $contentModel;

    public function __construct()
    {
        $this->contentModel = new Content();
    }

    public function index(): void
    {
        $page    = (int) ($_GET['page'] ?? 1);
        $filters = [
            "tipo"   => $_GET['tipo'] ?? null,
            "search" => $_GET['search'] ?? null,
            "status" => "publicado",
        ];

        $result = $this->contentModel->getPaginatedList($page, self::DEFAULT_PER_PAGE, $filters);

        View::render("Content/Views/public/index", [
            "conteudos"  => $result['data'],
            "pagination" => $result,
            "filters"    => $filters,
            "title"      => "Conteúdos",
        ]);
    }

    public function show(string $slug): void
    {
        $conteudo = $this->contentModel->findWithMediaBySlug($slug);

        if (!$conteudo || $conteudo['status'] !== 'publicado') {
            http_response_code(404);
            // fallback to 404 view if exists
            View::render("Content/Views/public/index", [
                "conteudos"  => [],
                "pagination" => [],
                "filters"    => [],
                "title"      => "Não encontrado",
            ]);
            return;
        }

        View::render("Content/Views/public/show", [
            "conteudo" => $conteudo,
            "title"    => $conteudo['titulo'],
        ]);
    }
}
