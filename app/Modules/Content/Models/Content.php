<?php
namespace App\Modules\Content\Models;

use App\Core\Model;
use PDO;

class Content extends Model
{
    protected string $table = "conteudos";

    public function getAll(?string $tipo = null): array
    {
        if ($tipo) {
            $statement = $this->database->prepare("SELECT * FROM {$this->table} WHERE tipo = ? ORDER BY criado_em DESC");
            $statement->execute([$tipo]);
        } else {
            $statement = $this->database->query("SELECT * FROM {$this->table} ORDER BY criado_em DESC");
        }
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $statement = $this->database->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $statement->execute([$id]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->database->prepare("SELECT * FROM {$this->table} WHERE slug = ?");
        $statement->execute([$slug]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function getPaginatedList(int $page = 1, int $perPage = 10, array $filters = []): array
    {
        $offset = ($page - 1) * $perPage;
        $whereClause = "WHERE id IS NOT NULL";
        $parameters = [];

        $whereClause = $this->applyFilters($whereClause, $parameters, $filters);

        $query = "
            SELECT * FROM {$this->table}
            {$whereClause} ORDER BY criado_em DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $statement = $this->database->prepare($query);
        $statement->execute($parameters);
        $items = $statement->fetchAll(PDO::FETCH_ASSOC);

        $total = $this->getTotalRecords($whereClause, $parameters);
        $totalPages = (int) ceil($total / $perPage);

        return [
            "data"    => $items,
            "total"   => $total,
            "page"    => $page,
            "perPage" => $perPage,
            "pages"   => $totalPages
        ];
    }

    private function applyFilters(string $whereClause, array &$parameters, array $filters): string
    {
        if (!empty($filters['tipo'])) {
            $whereClause .= " AND tipo = :tipo";
            $parameters[':tipo'] = $filters['tipo'];
        }

        if (!empty($filters['search'])) {
            $whereClause .= " AND (titulo LIKE :search OR conteudo LIKE :search OR pregador LIKE :search)";
            $parameters[':search'] = "%{$filters['search']}%";
        }

        if (!empty($filters['status'])) {
            $whereClause .= " AND status = :status";
            $parameters[':status'] = $filters['status'];
        }

        if (!empty($filters['pregador'])) {
            $whereClause .= " AND pregador LIKE :pregador";
            $parameters[':pregador'] = "%{$filters['pregador']}%";
        }

        if (!empty($filters['categoria'])) {
            $whereClause .= " AND categoria = :categoria";
            $parameters[':categoria'] = $filters['categoria'];
        }

        if (!empty($filters['local'])) {
            $whereClause .= " AND local LIKE :local";
            $parameters[':local'] = "%{$filters['local']}%";
        }

        if (!empty($filters['data_inicio'])) {
            $whereClause .= " AND (data_inicio >= :data_inicio OR data >= :data_inicio2)";
            $parameters[':data_inicio']  = $filters['data_inicio'];
            $parameters[':data_inicio2'] = $filters['data_inicio'];
        }

        if (!empty($filters['data_fim'])) {
            $whereClause .= " AND (data_fim <= :data_fim OR data <= :data_fim2)";
            $parameters[':data_fim']  = $filters['data_fim'];
            $parameters[':data_fim2'] = $filters['data_fim'];
        }

        return $whereClause;
    }

    private function getTotalRecords(string $whereClause, array $parameters): int
    {
        $countQuery = "SELECT COUNT(*) FROM {$this->table} {$whereClause}";
        $countStatement = $this->database->prepare($countQuery);
        $countStatement->execute($parameters);
        return (int) $countStatement->fetchColumn();
    }

    public function createRecord(array $data): int
    {
        $slug = $this->generateSlug($data['titulo']);

        $query = "
            INSERT INTO {$this->table}
            (tipo, titulo, slug, conteudo, pregador, categoria, publicado_em, local, data_inicio, data_fim, data, status)
            VALUES (:tipo, :titulo, :slug, :conteudo, :pregador, :categoria, :publicado_em, :local, :data_inicio, :data_fim, :data, :status)
        ";

        $statement = $this->database->prepare($query);
        $statement->execute([
            ':tipo'         => $data['tipo'],
            ':titulo'       => $data['titulo'],
            ':slug'         => $slug,
            ':conteudo'     => $data['conteudo'] ?? null,
            ':pregador'     => $data['pregador'] ?? null,
            ':categoria'    => $data['categoria'] ?? null,
            ':publicado_em' => !empty($data['publicado_em']) ? $data['publicado_em'] : null,
            ':local'        => $data['local'] ?? null,
            ':data_inicio'  => !empty($data['data_inicio']) ? $data['data_inicio'] : null,
            ':data_fim'     => !empty($data['data_fim']) ? $data['data_fim'] : null,
            ':data'         => !empty($data['data']) ? $data['data'] : null,
            ':status'       => $data['status'] ?? 'rascunho',
        ]);

        return (int) $this->database->lastInsertId();
    }

    public function updateRecord(int $id, array $data): bool
    {
        $slug = $this->generateSlug($data['titulo'], $id);

        $query = "
            UPDATE {$this->table}
            SET tipo=:tipo, titulo=:titulo, slug=:slug, conteudo=:conteudo,
                pregador=:pregador, categoria=:categoria, publicado_em=:publicado_em,
                local=:local, data_inicio=:data_inicio, data_fim=:data_fim,
                data=:data, status=:status
            WHERE id=:id
        ";

        $statement = $this->database->prepare($query);
        return $statement->execute([
            ':tipo'         => $data['tipo'],
            ':titulo'       => $data['titulo'],
            ':slug'         => $slug,
            ':conteudo'     => $data['conteudo'] ?? null,
            ':pregador'     => $data['pregador'] ?? null,
            ':categoria'    => $data['categoria'] ?? null,
            ':publicado_em' => !empty($data['publicado_em']) ? $data['publicado_em'] : null,
            ':local'        => $data['local'] ?? null,
            ':data_inicio'  => !empty($data['data_inicio']) ? $data['data_inicio'] : null,
            ':data_fim'     => !empty($data['data_fim']) ? $data['data_fim'] : null,
            ':data'         => !empty($data['data']) ? $data['data'] : null,
            ':status'       => $data['status'],
            ':id'           => $id,
        ]);
    }

    public function deleteRecord(int $id): bool
    {
        $statement = $this->database->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $statement->execute([$id]);
    }

    public function attachMedia(int $contentId, array $mediaIds): void
    {
        $query = "INSERT IGNORE INTO midia_conteudos (midia_id, conteudo_id) VALUES (:midia_id, :conteudo_id)";
        $statement = $this->database->prepare($query);

        foreach ($mediaIds as $mediaId) {
            $statement->execute([
                ':midia_id'    => $mediaId,
                ':conteudo_id' => $contentId,
            ]);
        }
    }

    public function detachAllMedia(int $contentId): bool
    {
        $statement = $this->database->prepare("DELETE FROM midia_conteudos WHERE conteudo_id = ?");
        return $statement->execute([$contentId]);
    }

    public function getAttachedMedia(int $contentId): array
    {
        $query = "
            SELECT m.*
            FROM midia_conteudos mc
            JOIN midia m ON mc.midia_id = m.id
            WHERE mc.conteudo_id = ?
        ";
        $statement = $this->database->prepare($query);
        $statement->execute([$contentId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findWithMedia(int $id): ?array
    {
        $query = "
            SELECT c.*, m.id AS midia_id, m.nome_arquivo, m.caminho_arquivo, m.tipo_arquivo, m.tipo_mime
            FROM {$this->table} c
            LEFT JOIN midia_conteudos mc ON mc.conteudo_id = c.id
            LEFT JOIN midia m ON m.id = mc.midia_id
            WHERE c.id = ?
        ";

        $statement = $this->database->prepare($query);
        $statement->execute([$id]);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) {
            return null;
        }

        return $this->buildFromRows($rows);
    }

    public function findWithMediaBySlug(string $slug): ?array
    {
        $query = "
            SELECT c.*, m.id AS midia_id, m.nome_arquivo, m.caminho_arquivo, m.tipo_arquivo, m.tipo_mime
            FROM {$this->table} c
            LEFT JOIN midia_conteudos mc ON mc.conteudo_id = c.id
            LEFT JOIN midia m ON m.id = mc.midia_id
            WHERE c.slug = ?
        ";

        $statement = $this->database->prepare($query);
        $statement->execute([$slug]);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) {
            return null;
        }

        return $this->buildFromRows($rows);
    }

    private function buildFromRows(array $rows): array
    {
        $firstRow = $rows[0];
        $content = [
            "id"           => $firstRow['id'],
            "tipo"         => $firstRow['tipo'],
            "titulo"       => $firstRow['titulo'],
            "slug"         => $firstRow['slug'],
            "conteudo"     => $firstRow['conteudo'],
            "pregador"     => $firstRow['pregador'],
            "categoria"    => $firstRow['categoria'],
            "publicado_em" => $firstRow['publicado_em'],
            "local"        => $firstRow['local'],
            "data_inicio"  => $firstRow['data_inicio'],
            "data_fim"     => $firstRow['data_fim'],
            "data"         => $firstRow['data'],
            "status"       => $firstRow['status'],
            "criado_em"    => $firstRow['criado_em'],
            "atualizado_em"=> $firstRow['atualizado_em'],
            "midias"       => [],
        ];

        foreach ($rows as $row) {
            if (!empty($row['midia_id'])) {
                $content['midias'][] = [
                    "id"             => $row['midia_id'],
                    "nome_arquivo"   => $row['nome_arquivo'],
                    "caminho_arquivo"=> $row['caminho_arquivo'],
                    "tipo_arquivo"   => $row['tipo_arquivo'],
                    "tipo_mime"      => $row['tipo_mime'],
                ];
            }
        }

        return $content;
    }

    public function generateSlug(string $title, ?int $excludeId = null): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $slug = preg_replace('/-+/', '-', trim($slug, '-'));

        if (empty($slug)) {
            $slug = 'conteudo';
        }

        return $this->ensureUniqueSlug($slug, $excludeId);
    }

    private function ensureUniqueSlug(string $slug, ?int $excludeId): string
    {
        $query = "SELECT COUNT(*) FROM {$this->table} WHERE slug = ?";
        $parameters = [$slug];

        if ($excludeId) {
            $query .= " AND id != ?";
            $parameters[] = $excludeId;
        }

        $statement = $this->database->prepare($query);
        $statement->execute($parameters);
        $count = (int) $statement->fetchColumn();

        return $count > 0 ? $slug . '-' . ($count + 1) : $slug;
    }

    public function getPreachers(): array
    {
        $query = "SELECT DISTINCT pregador FROM {$this->table} WHERE pregador IS NOT NULL AND tipo = 'sermao' ORDER BY pregador";
        $statement = $this->database->query($query);
        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getNextEvent(): ?array
    {
        $currentDate = date('Y-m-d H:i:s');
        $query = "
            SELECT * FROM {$this->table}
            WHERE tipo = 'evento'
              AND data_inicio > ?
              AND (status = 'pendente' OR status = 'em_andamento')
            ORDER BY data_inicio ASC
            LIMIT 1
        ";
        $statement = $this->database->prepare($query);
        $statement->execute([$currentDate]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function countByTipo(): array
    {
        $query = "SELECT tipo, COUNT(*) as total FROM {$this->table} GROUP BY tipo";
        $statement = $this->database->query($query);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        $result = ['sermao' => 0, 'publicacao' => 0, 'evento' => 0];
        foreach ($rows as $row) {
            $result[$row['tipo']] = (int) $row['total'];
        }
        return $result;
    }

    public function countByStatus(?string $tipo = null): array
    {
        $query = "SELECT status, COUNT(*) as total FROM {$this->table}";
        $params = [];

        if ($tipo) {
            $query .= " WHERE tipo = ?";
            $params[] = $tipo;
        }

        $query .= " GROUP BY status";
        $statement = $this->database->prepare($query);
        $statement->execute($params);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[$row['status']] = (int) $row['total'];
        }
        return $result;
    }
}
