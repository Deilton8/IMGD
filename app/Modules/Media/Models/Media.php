<?php
namespace App\Modules\Media\Models;

use App\Core\Model;
use PDO;

class Media extends Model
{
    protected string $table = 'midia';
    private const DEFAULT_LIMIT = 50;

    public function getAll(array $filters = [], int $limit = self::DEFAULT_LIMIT, int $offset = 0): array
    {
        $where  = 'WHERE 1=1';
        $params = [];

        if (!empty($filters['tipo'])) {
            $where .= ' AND tipo_arquivo = :tipo';
            $params[':tipo'] = $filters['tipo'];
        }
        if (!empty($filters['q'])) {
            $where .= ' AND nome_arquivo LIKE :q';
            $params[':q'] = "%{$filters['q']}%";
        }

        $stmt = $this->database->prepare(
            "SELECT * FROM {$this->table} {$where} ORDER BY criado_em DESC LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countRecords(array $filters = []): int
    {
        $where  = 'WHERE 1=1';
        $params = [];

        if (!empty($filters['tipo'])) {
            $where .= ' AND tipo_arquivo = :tipo';
            $params[':tipo'] = $filters['tipo'];
        }
        if (!empty($filters['q'])) {
            $where .= ' AND nome_arquivo LIKE :q';
            $params[':q'] = "%{$filters['q']}%";
        }

        $stmt = $this->database->prepare("SELECT COUNT(*) FROM {$this->table} {$where}");
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->database->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function createRecord(array $data): bool
    {
        $stmt = $this->database->prepare("
            INSERT INTO {$this->table}
                (caminho_arquivo, nome_arquivo, tipo_mime, tipo_arquivo, tamanho, criado_em)
            VALUES
                (:caminho_arquivo, :nome_arquivo, :tipo_mime, :tipo_arquivo, :tamanho, NOW())
        ");
        return $stmt->execute([
            ':caminho_arquivo' => $data['caminho_arquivo'],
            ':nome_arquivo'    => $data['nome_arquivo'],
            ':tipo_mime'       => $data['tipo_mime'],
            ':tipo_arquivo'    => $data['tipo_arquivo'],
            ':tamanho'         => $data['tamanho'],
        ]);
    }

    public function deleteRecord(int $id): bool
    {
        $stmt = $this->database->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
