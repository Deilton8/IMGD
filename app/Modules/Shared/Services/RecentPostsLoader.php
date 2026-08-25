<?php
namespace App\Modules\Shared\Services;

use App\Modules\Content\Models\Content;
use Exception;

/**
 * Carrega as publicações recentes exibidas no rodapé do site público.
 *
 * Foi extraída do partial de view (onde vivia como uma classe inteira
 * declarada dentro de um ficheiro incluído com `include`) para aqui por
 * duas razões: separar lógica de acesso a dados de apresentação, e evitar
 * um fatal error "Cannot declare class" caso o rodapé alguma vez seja
 * incluído mais do que uma vez no mesmo pedido (ex.: um futuro widget ou
 * pré-visualização via AJAX que reutilize o mesmo partial).
 */
class RecentPostsLoader
{
    private const POSTS_LIMIT = 3;
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    private static array $socialLinks = [
        'facebook'  => 'https://web.facebook.com/www.imgdjeque.org.mz',
        'youtube'   => 'https://youtube.com/@imgdvideos',
        'instagram' => 'https://www.instagram.com/apostolojeque',
    ];

    public static function loadRecentPosts(array &$recentPosts): void
    {
        if (isset($recentPosts) && is_array($recentPosts) && !empty($recentPosts)) {
            return;
        }

        try {
            $recentPosts = self::fetchRecentPosts();
        } catch (Exception $e) {
            error_log(sprintf("Erro ao carregar posts: %s [%s:%s]", $e->getMessage(), $e->getFile(), $e->getLine()));
            $recentPosts = [];
        }
    }

    private static function fetchRecentPosts(): array
    {
        $model  = new Content();
        $result = $model->getPaginatedList(1, self::POSTS_LIMIT, ['tipo' => 'publicacao', 'status' => 'publicado']);
        $posts  = [];

        foreach ($result['data'] as $post) {
            if (!isset($post['id'])) {
                continue;
            }

            $fullPost = $model->findWithMedia($post['id']);
            if (empty($fullPost['titulo'])) {
                continue;
            }

            if (!isset($fullPost['midias']) || !is_array($fullPost['midias'])) {
                $fullPost['midias'] = [];
            }

            $fullPost['midias'] = array_filter($fullPost['midias'], function ($midia) {
                $extension = strtolower(pathinfo($midia['caminho_arquivo'] ?? '', PATHINFO_EXTENSION));
                return in_array($extension, self::IMAGE_EXTENSIONS, true);
            });

            $posts[] = $fullPost;
        }

        return $posts;
    }

    /**
     * Normaliza um caminho de ficheiro guardado na base de dados para um
     * URL público válido: remove um eventual prefixo "public/" (usado por
     * dados legados, já que a pasta pública é a própria raiz do site) e
     * garante exatamente uma barra inicial.
     */
    public static function normalizeAssetPath(string $path): string
    {
        $withoutPublicPrefix = preg_replace('#^/?public/#', '', $path);
        return '/' . ltrim($withoutPublicPrefix, '/');
    }

    public static function getSocialLinks(): array
    {
        return self::$socialLinks;
    }
}
