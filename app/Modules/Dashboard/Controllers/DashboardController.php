<?php
namespace App\Modules\Dashboard\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Modules\Dashboard\Models\Dashboard;

class DashboardController extends Controller
{
    private const DEFAULT_LIMIT   = 6;
    private const DASHBOARD_TITLE = "Dashboard";

    protected Dashboard $dashboardModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->dashboardModel = new Dashboard();
    }

    public function index(): void
    {
        try {
            View::render("Dashboard/Views/index", [
                "title"            => self::DASHBOARD_TITLE,
                "usuario"          => $_SESSION["usuario"] ?? [],
                "estatisticas"     => $this->dashboardModel->getStatistics(),
                "eventos"          => $this->dashboardModel->getUpcomingEvents(self::DEFAULT_LIMIT),
                "conteudos"        => $this->dashboardModel->getLatestContents(self::DEFAULT_LIMIT),
                "mensagens"        => $this->dashboardModel->getLatestMessages(5),
                "conteudoPorTipo"  => $this->dashboardModel->getContentByTipo(),
                "conteudoPorStatus"=> $this->dashboardModel->getContentByStatus(),
                "atividadesRecentes" => $this->dashboardModel->getRecentActivity(8),
            ]);
        } catch (\Exception $e) {
            error_log("Erro no dashboard: " . $e->getMessage());
            View::render("Dashboard/Views/index", [
                "title" => self::DASHBOARD_TITLE, "usuario" => $_SESSION["usuario"] ?? [],
                "estatisticas" => [], "eventos" => [], "conteudos" => [],
                "mensagens" => [], "conteudoPorTipo" => [], "conteudoPorStatus" => [], "atividadesRecentes" => [],
            ]);
        }
    }

    /**
     * Usado pelo botão/refresh automático do dashboard (a cada 2 minutos)
     * para atualizar os cartões de estatística sem recarregar a página inteira.
     */
    public function apiEstatisticas(): void
    {
        try {
            $estatisticas = $this->dashboardModel->getStatistics();

            $this->json([
                'success' => true,
                'data' => array_merge($estatisticas, [
                    'novas_mensagens' => $estatisticas['mensagens_nao_lidas'] ?? 0,
                ]),
            ]);
        } catch (\Exception $e) {
            error_log("Erro na API de estatísticas do dashboard: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Não foi possível carregar as estatísticas.'], 500);
        }
    }

    /**
     * Usado pelo botão "Carregar mais atividades" da lista de atividade recente.
     */
    public function apiAtividades(): void
    {
        try {
            $limite = max(1, min(50, (int) ($_GET['limite'] ?? 10)));

            $this->json([
                'success' => true,
                'data' => $this->dashboardModel->getRecentActivity($limite),
            ]);
        } catch (\Exception $e) {
            error_log("Erro na API de atividades do dashboard: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Não foi possível carregar as atividades.'], 500);
        }
    }
}
