<?php
// Inicialização do sistema
require_once __DIR__ . "/../app/Core/Config.php";
require_once __DIR__ . "/../app/Core/Router.php";

use App\Core\Config;

// Configuração de erro: nunca expor detalhes internos a quem visita o site.
// Define APP_ENV=development no .env para ver os erros no navegador em ambiente local.
$isDevelopmentEnvironment = Config::get('app_env', 'production') === 'development';
ini_set("display_errors", $isDevelopmentEnvironment ? "1" : "0");
ini_set("log_errors", "1");
error_reporting(E_ALL);

// Autoloader
spl_autoload_register(function ($className) {
    $appNamespace = "App\\";
    $baseDirectory = __DIR__ . "/../app/";

    if (strncmp($appNamespace, $className, strlen($appNamespace)) !== 0) {
        return;
    }

    $relativeClass = substr($className, strlen($appNamespace));
    $filePath = $baseDirectory . str_replace("\\", "/", $relativeClass) . ".php";

    if (file_exists($filePath)) {
        require $filePath;
    }
});

use App\Core\Router;

$router = new Router();

// Definição de rotas
defineRoutes($router);

// Executa o roteamento
$router->dispatch();

/**
 * Define todas as rotas do sistema
 */
function defineRoutes(Router $router)
{
    defineStaticRoutes($router);
    defineUserRoutes($router);
    defineAuthRoutes($router);
    defineDashboardRoutes($router);
    defineMediaRoutes($router);
    defineContentRoutes($router);
    defineContatoRoutes($router);
    defineLegacyRedirects($router);
}

/**
 * Rotas estáticas (públicas)
 */
function defineStaticRoutes(Router $router)
{
    $router->get('/', 'Home\\Controllers\\HomeController@index');
    $router->get('/sobre-imgd', 'Static\\Controllers\\StaticController@imgd');
    $router->get('/declaracao-de-fe', 'Static\\Controllers\\StaticController@declaracaoFe');
    $router->get('/apostolo-jeque', 'Static\\Controllers\\StaticController@apostoloJeque');
    $router->get('/acao-social', 'Static\\Controllers\\StaticController@acaoSocial');
}

/**
 * Rotas de usuários (admin)
 */
function defineUserRoutes(Router $router)
{
    // Listagem e CRUD
    $router->get('/admin/usuarios', 'User\\Controllers\\UserController@index');
    $router->get('/admin/usuario/criar', 'User\\Controllers\\UserController@create');
    $router->post('/admin/usuario/criar', 'User\\Controllers\\UserController@create');
    $router->get('/admin/usuario/{id}', 'User\\Controllers\\UserController@profile');
    $router->get('/admin/usuario/{id}/editar', 'User\\Controllers\\UserController@edit');
    $router->post('/admin/usuario/{id}/editar', 'User\\Controllers\\UserController@edit');
    $router->get('/admin/usuario/{id}/deletar', 'User\\Controllers\\UserController@delete');

    // Status
    $router->get('/admin/usuario/{id}/mudar-status', 'User\\Controllers\\UserController@toggleStatus');
}

/**
 * Rotas de autenticação
 */
function defineAuthRoutes(Router $router)
{
    $router->get('/admin/login', 'Auth\\Controllers\\AuthController@login');
    $router->post('/admin/login', 'Auth\\Controllers\\AuthController@login');
    $router->get('/admin/logout', 'Auth\\Controllers\\AuthController@logout');
    $router->get('/admin/esqueci-senha', 'Auth\\Controllers\\AuthController@forgotPassword');
    $router->post('/admin/esqueci-senha', 'Auth\\Controllers\\AuthController@forgotPassword');
    $router->get('/admin/resetar-senha', 'Auth\\Controllers\\AuthController@resetPassword');
    $router->post('/admin/resetar-senha', 'Auth\\Controllers\\AuthController@resetPassword');
}

/**
 * Rotas do dashboard
 */
function defineDashboardRoutes(Router $router)
{
    $router->get('/admin', 'Dashboard\\Controllers\\DashboardController@index');
    $router->get('/admin/dashboard/api/estatisticas', 'Dashboard\\Controllers\\DashboardController@apiEstatisticas');
    $router->get('/admin/dashboard/api/atividades', 'Dashboard\\Controllers\\DashboardController@apiAtividades');
}

/**
 * Rotas de mídia
 */
function defineMediaRoutes(Router $router)
{
    $router->get('/admin/midia', 'Media\\Controllers\\MediaController@index');
    $router->post('/admin/midia/criar', 'Media\\Controllers\\MediaController@create');
    $router->get('/admin/midia/{id}/deletar', 'Media\\Controllers\\MediaController@delete');
}

/**
 * Rotas unificadas de conteúdo (Sermões, Publicações e Eventos)
 */
function defineContentRoutes(Router $router)
{
    // Admin
    $router->get('/admin/conteudos', 'Content\\Controllers\\ContentController@index');
    $router->get('/admin/conteudo/criar', 'Content\\Controllers\\ContentController@create');
    $router->post('/admin/conteudo/criar', 'Content\\Controllers\\ContentController@create');
    $router->get('/admin/conteudo/{id}', 'Content\\Controllers\\ContentController@show');
    $router->get('/admin/conteudo/{id}/editar', 'Content\\Controllers\\ContentController@edit');
    $router->post('/admin/conteudo/{id}/editar', 'Content\\Controllers\\ContentController@edit');
    $router->get('/admin/conteudo/{id}/deletar', 'Content\\Controllers\\ContentController@delete');

    // Público
    $router->get('/conteudos', 'Content\\Controllers\\PublicContentController@index');
    $router->get('/conteudo/{slug}', 'Content\\Controllers\\PublicContentController@show');
}

/**
 * Rotas de contato
 */
function defineContatoRoutes(Router $router)
{
    // Admin
    $router->get('/admin/contato', 'Contato\\Controllers\\ContatoController@index');
    $router->get('/admin/contato/{id}', 'Contato\\Controllers\\ContatoController@show');
    $router->get('/admin/contato/{id}/deletar', 'Contato\\Controllers\\ContatoController@delete');

    // Público
    $router->get('/contato', 'Contato\\Controllers\\ContatoPublicController@index');
    $router->post('/contato', 'Contato\\Controllers\\ContatoPublicController@create');
}
/**
 * Redirects permanentes (301) das URLs antigas para as novas.
 * Preserva a compatibilidade com links externos e SEO.
 */
function defineLegacyRedirects(Router $router)
{
    // Listagens antigas → nova listagem filtrada
    $router->get('/sermoes',    fn() => redirect301('/conteudos?tipo=sermao'));
    $router->get('/blog',       fn() => redirect301('/conteudos?tipo=publicacao'));
    $router->get('/eventos',    fn() => redirect301('/conteudos?tipo=evento'));

    // Detalhe antigo → novo (slug mantém-se)
    $router->get('/sermao/{slug}',    fn($slug) => redirect301("/conteudo/{$slug}"));
    $router->get('/blog/{slug}',      fn($slug) => redirect301("/conteudo/{$slug}"));
    $router->get('/evento/{slug}',    fn($slug) => redirect301("/conteudo/{$slug}"));

    // Admin antigo → novo
    $router->get('/admin/sermoes',              fn() => redirect301('/admin/conteudos?tipo=sermao'));
    $router->get('/admin/publicacoes',          fn() => redirect301('/admin/conteudos?tipo=publicacao'));
    $router->get('/admin/eventos',              fn() => redirect301('/admin/conteudos?tipo=evento'));
    $router->get('/admin/sermao/{id}',          fn($id) => redirect301("/admin/conteudo/{$id}"));
    $router->get('/admin/sermao/{id}/editar',   fn($id) => redirect301("/admin/conteudo/{$id}/editar"));
    $router->get('/admin/publicacao/{id}',      fn($id) => redirect301("/admin/conteudo/{$id}"));
    $router->get('/admin/publicacao/{id}/editar', fn($id) => redirect301("/admin/conteudo/{$id}/editar"));
    $router->get('/admin/evento/{id}',          fn($id) => redirect301("/admin/conteudo/{$id}"));
    $router->get('/admin/evento/{id}/editar',   fn($id) => redirect301("/admin/conteudo/{$id}/editar"));
}

function redirect301(string $url): never
{
    http_response_code(301);
    header("Location: {$url}");
    exit;
}
