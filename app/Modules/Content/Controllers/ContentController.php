<?php
namespace App\Modules\Content\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Modules\Content\Models\Content;
use App\Modules\Media\Models\Media;

class ContentController extends Controller
{
    private Content $contentModel;
    private Media $mediaModel;

    public function __construct()
    {
        $this->requireAuth();

        $this->contentModel = new Content();
        $this->mediaModel   = new Media();
    }

    public function index(): void
    {
        $conteudos = $this->contentModel->getAll();
        $preachers = $this->contentModel->getPreachers();

        View::render("Content/Views/admin/index", [
            "conteudos"  => $conteudos,
            "pregadores" => $preachers,
            "title"      => "Gerenciar Conteúdos",
        ]);
    }

    public function show(int $id): void
    {
        $conteudo = $this->contentModel->findWithMedia($id);

        if (!$conteudo) {
            $this->flash('Conteúdo não encontrado.', 'error');
            header("Location: /admin/conteudos");
            exit;
        }

        View::render("Content/Views/admin/show", [
            "conteudo" => $conteudo,
            "title"    => "Detalhes do Conteúdo",
        ]);
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleCreation();
            return;
        }

        $this->renderCreateForm();
    }

    private function handleCreation(): void
    {
        try {
            $contentId = $this->contentModel->createRecord($_POST);

            if (!empty($_POST['midias'])) {
                $this->contentModel->attachMedia($contentId, $_POST['midias']);
            }

            $this->flash('Conteúdo criado com sucesso.', 'success');
            header("Location: /admin/conteudos");
            exit;
        } catch (\Exception $e) {
            $this->flash($e->getMessage(), 'error');
            $this->renderCreateForm();
        }
    }

    private function renderCreateForm(): void
    {
        $mediaItems = $this->mediaModel->getAll();
        $preachers  = $this->contentModel->getPreachers();

        View::render("Content/Views/admin/create", [
            "title"      => "Criar Conteúdo",
            "midias"     => $mediaItems,
            "pregadores" => $preachers,
        ]);
    }

    public function edit(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleUpdate($id);
            return;
        }

        $this->renderEditForm($id);
    }

    private function handleUpdate(int $id): void
    {
        try {
            $this->contentModel->updateRecord($id, $_POST);
            $this->contentModel->detachAllMedia($id);

            if (!empty($_POST['midias'])) {
                $this->contentModel->attachMedia($id, $_POST['midias']);
            }

            $this->flash('Conteúdo atualizado com sucesso.', 'success');
            header("Location: /admin/conteudos");
            exit;
        } catch (\Exception $e) {
            $this->flash($e->getMessage(), 'error');
            $this->renderEditForm($id);
        }
    }

    private function renderEditForm(int $id): void
    {
        $conteudo = $this->contentModel->findWithMedia($id);

        if (!$conteudo) {
            $this->flash('Conteúdo não encontrado.', 'error');
            header("Location: /admin/conteudos");
            exit;
        }

        $mediaItems     = $this->mediaModel->getAll();
        $attachedMedia  = $this->contentModel->getAttachedMedia($id);
        $preachers      = $this->contentModel->getPreachers();

        View::render("Content/Views/admin/edit", [
            "conteudo"        => $conteudo,
            "midias"          => $mediaItems,
            "midiasConteudo"  => array_column($attachedMedia, 'id'),
            "pregadores"      => $preachers,
            "title"           => "Editar Conteúdo",
        ]);
    }

    public function delete(int $id): void
    {
        try {
            $this->contentModel->deleteRecord($id);
            $this->flash('Conteúdo removido com sucesso.', 'success');
        } catch (\Exception $e) {
            $this->flash($e->getMessage(), 'error');
        }

        header("Location: /admin/conteudos");
        exit;
    }
}
