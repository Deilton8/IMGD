<?php
namespace App\Modules\Media\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Modules\Media\Models\Media;

class MediaController extends Controller
{
    private const ITEMS_PER_PAGE   = 24;
    private const UPLOAD_DIR       = 'uploads/';
    private const MAX_FILE_SIZE    = 52428800; // 50 MB

    private const MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
        'video/mp4'  => 'mp4',
        'video/webm' => 'webm',
        'video/ogg'  => 'ogv',
        'audio/mpeg' => 'mp3',
        'audio/ogg'  => 'oga',
        'audio/wav'  => 'wav',
        'audio/x-wav' => 'wav',
        'audio/mp4'  => 'm4a',
        'application/pdf' => 'pdf',
    ];

    private Media $mediaModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->mediaModel = new Media();
    }

    public function index(): void
    {
        $filters = [
            'tipo' => $_GET['tipo'] ?? null,
            'q'    => $_GET['q']    ?? null,
        ];
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;

        $midias      = $this->mediaModel->getAll($filters, self::ITEMS_PER_PAGE, $offset);
        $total       = $this->mediaModel->countRecords($filters);
        $totalPages  = (int)ceil($total / self::ITEMS_PER_PAGE);

        View::render('Media/Views/index', [
            'title'      => 'Biblioteca de Mídia',
            'midias'     => $midias,
            'page'       => $page,
            'totalPages' => $totalPages,
            'total'      => $total,
            'filters'    => $filters,
        ]);
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['arquivos'])) {
            $this->redirect('/admin/midia');
        }

        $this->ensureUploadDir();
        $errors   = [];
        $uploaded = 0;

        $files = $_FILES['arquivos'];
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                $errors[] = "Erro no ficheiro {$files['name'][$i]}: código {$files['error'][$i]}";
                continue;
            }
            if ($files['size'][$i] > self::MAX_FILE_SIZE) {
                $errors[] = "{$files['name'][$i]} excede o limite de 50 MB.";
                continue;
            }

            // Nunca confiar em $files['type']: é o próprio cliente que o
            // envia no pedido HTTP, e é trivial forjá-lo. A única forma
            // fiável de saber o que o ficheiro realmente é consiste em
            // inspecionar os seus bytes no servidor.
            $realMimeType = $this->detectRealMimeType($files['tmp_name'][$i]);

            if ($realMimeType === null || !isset(self::MIME_TO_EXTENSION[$realMimeType])) {
                $errors[] = "{$files['name'][$i]}: tipo de ficheiro não permitido.";
                continue;
            }

            // A extensão gravada em disco também vem do tipo já validado,
            // nunca do nome de ficheiro enviado — caso contrário um
            // ficheiro poderia ser guardado como ".php" independentemente
            // do seu conteúdo real.
            $extension = self::MIME_TO_EXTENSION[$realMimeType];
            $filename  = uniqid('midia_', true) . '.' . $extension;
            $path      = self::UPLOAD_DIR . $filename;

            if (move_uploaded_file($files['tmp_name'][$i], $path)) {
                $this->mediaModel->createRecord([
                    'caminho_arquivo' => $path,
                    'nome_arquivo'    => $files['name'][$i],
                    'tipo_mime'       => $realMimeType,
                    'tipo_arquivo'    => $this->resolveFileType($realMimeType),
                    'tamanho'         => $files['size'][$i],
                ]);
                $uploaded++;
            } else {
                $errors[] = "{$files['name'][$i]}: falha ao guardar o ficheiro.";
            }
        }

        if (!empty($errors)) {
            $this->flash(implode(' | ', $errors), 'error');
        } else {
            $this->flash("{$uploaded} ficheiro(s) enviado(s) com sucesso.", 'success');
        }

        $this->redirect('/admin/midia');
    }

    /**
     * Determina o tipo MIME real de um ficheiro enviado inspecionando os
     * seus bytes (assinatura/magic numbers), em vez de confiar em
     * metadados fornecidos pelo cliente.
     */
    private function detectRealMimeType(string $tmpFilePath): ?string
    {
        if (!is_uploaded_file($tmpFilePath)) {
            return null;
        }

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($fileInfo === false) {
            return null;
        }

        $mimeType = finfo_file($fileInfo, $tmpFilePath);
        finfo_close($fileInfo);

        return $mimeType !== false ? $mimeType : null;
    }

    public function delete(int $id): void
    {
        $media = $this->mediaModel->findById($id);

        if ($media) {
            if (!empty($media['caminho_arquivo']) && file_exists($media['caminho_arquivo'])) {
                unlink($media['caminho_arquivo']);
            }
            $this->mediaModel->deleteRecord($id);
            $this->flash('Mídia removida com sucesso.', 'success');
        } else {
            $this->flash('Mídia não encontrada.', 'error');
        }

        $this->redirect('/admin/midia');
    }

    private function resolveFileType(string $mime): string
    {
        return match(true) {
            str_starts_with($mime, 'image/') => 'imagem',
            str_starts_with($mime, 'video/') => 'video',
            str_starts_with($mime, 'audio/') => 'audio',
            $mime === 'application/pdf'       => 'pdf',
            default                           => 'documento',
        };
    }

    private function ensureUploadDir(): void
    {
        if (!is_dir(self::UPLOAD_DIR)) {
            mkdir(self::UPLOAD_DIR, 0755, true);
        }
    }
}
