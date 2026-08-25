<?php
namespace App\Modules\Dashboard\Models;

use App\Core\Model;
use PDO;
use PDOException;
use DateTime;

class Dashboard extends Model
{
    private const DEFAULT_LIMIT = 5;
    private const STATISTICS_MONTHS = 6;

    private array $activityIcons = [
        'sermao'     => '📖',
        'publicacao' => '📰',
        'evento'     => '📅',
        'mensagem'   => '✉️',
    ];

    private array $activityColors = [
        'sermao'     => 'text-purple-600 bg-purple-100',
        'publicacao' => 'text-blue-600 bg-blue-100',
        'evento'     => 'text-green-600 bg-green-100',
        'mensagem'   => 'text-orange-600 bg-orange-100',
    ];

    public function getStatistics(): array
    {
        try {
            $stats = [];

            // Contagens da tabela unificada
            $tipos = [
                'sermao'     => ['chave' => 'sermoes', 'label' => 'Sermões'],
                'publicacao' => ['chave' => 'publicacoes', 'label' => 'Publicações'],
                'evento'     => ['chave' => 'eventos', 'label' => 'Eventos'],
            ];
            foreach ($tipos as $tipo => $info) {
                $stmt = $this->database->prepare("SELECT COUNT(*) FROM conteudos WHERE tipo = ?");
                $stmt->execute([$tipo]);
                $stats[$info['chave']] = ['total' => (int)$stmt->fetchColumn(), 'label' => $info['label']];
            }

            // Total de conteúdos
            $stmt = $this->database->query("SELECT COUNT(*) FROM conteudos");
            $stats['conteudos'] = ['total' => (int)$stmt->fetchColumn(), 'label' => 'Conteúdos'];

            // Publicados
            $stmt = $this->database->query("SELECT COUNT(*) FROM conteudos WHERE status = 'publicado'");
            $stats['publicados'] = (int)$stmt->fetchColumn();

            // Rascunhos
            $stmt = $this->database->query("SELECT COUNT(*) FROM conteudos WHERE status = 'rascunho'");
            $stats['rascunhos'] = (int)$stmt->fetchColumn();

            // Mídias
            $stmt = $this->database->query("SELECT COUNT(*) FROM midia");
            $stats['midia'] = ['total' => (int)$stmt->fetchColumn(), 'label' => 'Mídias'];

            // Usuários
            $stmt = $this->database->query("SELECT COUNT(*) FROM usuarios");
            $stats['usuarios'] = ['total' => (int)$stmt->fetchColumn(), 'label' => 'Usuários'];

            $stmt = $this->database->query("SELECT COUNT(*) FROM usuarios WHERE status = 'ativo'");
            $stats['usuarios_ativos'] = (int)$stmt->fetchColumn();

            // Mensagens
            $stmt = $this->database->query("SELECT COUNT(*) FROM mensagens_contato");
            $stats['mensagens_contato'] = ['total' => (int)$stmt->fetchColumn(), 'label' => 'Mensagens'];

            $stmt = $this->database->query("SELECT COUNT(*) FROM mensagens_contato WHERE lida = 0");
            $stats['mensagens_nao_lidas'] = (int)$stmt->fetchColumn();

            // Eventos hoje
            $stmt = $this->database->query("SELECT COUNT(*) FROM conteudos WHERE tipo='evento' AND DATE(data_inicio) = CURDATE()");
            $stats['eventos_hoje'] = (int)$stmt->fetchColumn();

            return $stats;
        } catch (PDOException $e) {
            error_log("Erro ao buscar estatísticas: " . $e->getMessage());
            return $this->getFallbackStatistics();
        }
    }

    private function getFallbackStatistics(): array
    {
        return [
            'conteudos'          => ['total' => 0, 'label' => 'Conteúdos'],
            'sermoes'            => ['total' => 0, 'label' => 'Sermões'],
            'publicacoes'        => ['total' => 0, 'label' => 'Publicações'],
            'eventos'            => ['total' => 0, 'label' => 'Eventos'],
            'midia'              => ['total' => 0, 'label' => 'Mídias'],
            'usuarios'           => ['total' => 0, 'label' => 'Usuários'],
            'mensagens_contato'  => ['total' => 0, 'label' => 'Mensagens'],
            'publicados'         => 0,
            'rascunhos'          => 0,
            'usuarios_ativos'    => 0,
            'mensagens_nao_lidas'=> 0,
            'eventos_hoje'       => 0,
        ];
    }

    public function getLatestContents(int $limit = self::DEFAULT_LIMIT, ?string $tipo = null): array
    {
        try {
            if ($tipo) {
                $stmt = $this->database->prepare("
                    SELECT * FROM conteudos WHERE tipo = ? AND status = 'publicado'
                    ORDER BY criado_em DESC LIMIT ?
                ");
                $stmt->execute([$tipo, $limit]);
            } else {
                $stmt = $this->database->prepare("
                    SELECT * FROM conteudos WHERE status = 'publicado'
                    ORDER BY criado_em DESC LIMIT ?
                ");
                $stmt->execute([$limit]);
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar conteúdos: " . $e->getMessage());
            return [];
        }
    }

    public function getUpcomingEvents(int $limit = self::DEFAULT_LIMIT): array
    {
        try {
            $stmt = $this->database->prepare("
                SELECT * FROM conteudos
                WHERE tipo = 'evento' AND data_inicio >= NOW()
                AND status IN ('pendente','em_andamento','publicado')
                ORDER BY data_inicio ASC LIMIT ?
            ");
            $stmt->execute([$limit]);
            $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($events as &$e) {
                $e['data_formatada']  = date('d/m H:i', strtotime($e['data_inicio']));
                $e['dias_restantes']  = $this->calcDaysRemaining($e['data_inicio']);
            }
            return $events;
        } catch (PDOException $e) {
            error_log("Erro ao buscar próximos eventos: " . $e->getMessage());
            return [];
        }
    }

    public function getLatestMessages(int $limit = self::DEFAULT_LIMIT): array
    {
        try {
            $stmt = $this->database->prepare("
                SELECT id, nome, email, assunto, mensagem, criado_em, lida
                FROM mensagens_contato ORDER BY criado_em DESC LIMIT ?
            ");
            $stmt->execute([$limit]);
            $msgs = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($msgs as &$m) {
                $m['criado_formatado'] = date('d/m/Y H:i', strtotime($m['criado_em']));
                $m['resumo'] = strlen($m['mensagem']) > 80 ? substr($m['mensagem'], 0, 80) . '...' : $m['mensagem'];
            }
            return $msgs;
        } catch (PDOException $e) {
            error_log("Erro ao buscar mensagens recentes: " . $e->getMessage());
            return [];
        }
    }

    public function getContentByTipo(): array
    {
        try {
            $stmt = $this->database->query("SELECT tipo, COUNT(*) AS total FROM conteudos GROUP BY tipo");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $result = [];
            foreach ($rows as $r) {
                $result[$r['tipo']] = (int)$r['total'];
            }
            return $result;
        } catch (PDOException $e) {
            error_log("Erro ao agrupar conteúdos por tipo: " . $e->getMessage());
            return [];
        }
    }

    public function getContentByStatus(): array
    {
        try {
            $stmt = $this->database->query("SELECT status, COUNT(*) AS total FROM conteudos GROUP BY status ORDER BY total DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao agrupar conteúdos por status: " . $e->getMessage());
            return [];
        }
    }

    public function getMonthlyStatistics(int $months = self::STATISTICS_MONTHS): array
    {
        try {
            $stmt = $this->database->prepare("
                SELECT DATE_FORMAT(criado_em, '%Y-%m') AS mes, COUNT(*) AS total
                FROM conteudos
                WHERE criado_em >= DATE_SUB(NOW(), INTERVAL ? MONTH)
                GROUP BY mes ORDER BY mes ASC
            ");
            $stmt->execute([$months]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar estatísticas mensais: " . $e->getMessage());
            return [];
        }
    }

    public function getRecentActivity(int $limit = 10): array
    {
        try {
            $stmt = $this->database->prepare("
                (SELECT tipo, id, titulo AS descricao, criado_em AS data FROM conteudos)
                UNION ALL
                (SELECT 'mensagem' AS tipo, id, CONCAT('Mensagem de ', nome) AS descricao, criado_em AS data FROM mensagens_contato)
                ORDER BY data DESC LIMIT ?
            ");
            $stmt->execute([$limit]);
            $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($activities as &$a) {
                $a['data_formatada'] = date('d/m H:i', strtotime($a['data']));
                $a['icone']          = $this->activityIcons[$a['tipo']] ?? '📌';
                $a['cor']            = $this->activityColors[$a['tipo']] ?? 'text-gray-600 bg-gray-100';
            }
            return $activities;
        } catch (PDOException $e) {
            error_log("Erro ao buscar atividade recente: " . $e->getMessage());
            return [];
        }
    }

    private function calcDaysRemaining(string $date): string
    {
        $diff = (new DateTime())->diff(new DateTime($date));
        if ($diff->days === 0) return 'Hoje';
        if ($diff->days === 1) return 'Amanhã';
        return "Em {$diff->days} dias";
    }
}
