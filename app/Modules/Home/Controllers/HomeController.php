<?php
namespace App\Modules\Home\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Modules\Content\Models\Content;

class HomeController extends Controller
{
    private const RECENT_ITEMS_LIMIT = 3;

    private Content $contentModel;

    public function __construct()
    {
        $this->contentModel = new Content();
    }

    public function index(): void
    {
        $sermaoIds = $this->contentModel->getPaginatedList(1, self::RECENT_ITEMS_LIMIT, ['tipo' => 'sermao', 'status' => 'publicado'])['data'];
        $publicacaoIds = $this->contentModel->getPaginatedList(1, self::RECENT_ITEMS_LIMIT, ['tipo' => 'publicacao', 'status' => 'publicado'])['data'];
        $eventoIds = $this->contentModel->getPaginatedList(1, self::RECENT_ITEMS_LIMIT, ['tipo' => 'evento', 'status' => 'publicado'])['data'];

        $sermoes = array_filter(array_map(fn($i) => $this->contentModel->findWithMedia($i['id']), $sermaoIds));
        $publicacoes = array_filter(array_map(fn($i) => $this->contentModel->findWithMedia($i['id']), $publicacaoIds));
        $eventos = array_filter(array_map(fn($i) => $this->contentModel->findWithMedia($i['id']), $eventoIds));

        View::render("Home/Views/index", [
            "title" => "Igreja Ministério da Graça de Deus — IMGD",
            "sermoes" => array_values($sermoes),
            "publicacoes" => array_values($publicacoes),
            "eventos" => array_values($eventos),
            "proximo_evento" => $this->contentModel->getNextEvent(),
        ]);
    }
}