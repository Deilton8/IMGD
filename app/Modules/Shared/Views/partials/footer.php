<?php

use App\Modules\Shared\Services\RecentPostsLoader;

$recentPosts = $recentPosts ?? [];
RecentPostsLoader::loadRecentPosts($recentPosts);
$socialLinks = RecentPostsLoader::getSocialLinks();
?>

<!-- Social Bar -->
<section class="social-bar" aria-labelledby="social-heading">
    <div class="max-w-screen-xl mx-auto px-6">
        <h2 id="social-heading" class="sr-only">Siga-nos nas redes sociais</h2>
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">

            <div class="text-center lg:text-left">
                <p class="text-white/20 font-mono text-[11px] tracking-[0.2em] uppercase mb-2">Siga-nos</p>
                <h3 class="text-white text-2xl font-display font-semibold"
                    style="font-family:'Cormorant Garamond',serif;">
                    Junte-se à Nossa Comunidade Online
                </h3>
                <p class="text-[#f59e0b]/70 text-sm mt-1" style="font-family:'DM Sans',sans-serif;">
                    Acompanhe nossas atividades e mensagens inspiradoras
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-3">
                <a href="<?= htmlspecialchars($socialLinks['facebook']) ?>" target="_blank" rel="noopener noreferrer"
                    class="social-bar-btn social-bar-btn-fb" aria-label="Siga-nos no Facebook">
                    <i class="fab fa-facebook-f"></i>
                    <span>Facebook</span>
                </a>
                <a href="<?= htmlspecialchars($socialLinks['youtube']) ?>" target="_blank" rel="noopener noreferrer"
                    class="social-bar-btn social-bar-btn-yt" aria-label="Inscreva-se no YouTube">
                    <i class="fab fa-youtube"></i>
                    <span>YouTube</span>
                </a>
                <a href="<?= htmlspecialchars($socialLinks['instagram']) ?>" target="_blank" rel="noopener noreferrer"
                    class="social-bar-btn social-bar-btn-ig" aria-label="Siga-nos no Instagram">
                    <i class="fab fa-instagram"></i>
                    <span>Instagram</span>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer" role="contentinfo">
    <div class="max-w-screen-xl mx-auto px-6 py-16 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-16">

            <!-- Links Rápidos -->
            <div>
                <h3 class="footer-heading">Links Rápidos</h3>
                <nav aria-label="Links úteis do site">
                    <ul class="space-y-0.5">
                        <?php
                        $quickLinks = [
                            ['/sobre-imgd', 'Sobre IMGD'],
                            ['/apostolo-jeque', 'Apóstolo Jeque'],
                            ['/acao-social', 'Acção Social'],
                            ['/conteudos?tipo=evento', 'Eventos'],
                        ];
                        foreach ($quickLinks as [$url, $label]):
                            ?>
                            <li>
                                <a href="<?= $url ?>" class="footer-link">
                                    <i class="fas fa-chevron-right"></i>
                                    <?= $label ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <!-- Mais Informações -->
            <div>
                <h3 class="footer-heading">Mais Informações</h3>
                <nav aria-label="Mais links do site">
                    <ul class="space-y-0.5">
                        <?php
                        $moreLinks = [
                            ['/conteudos?tipo=sermao', 'Mensagens'],
                            ['/conteudos?tipo=publicacao', 'Publicações'],
                            ['/declaracao-de-fe', 'Declaração de Fé'],
                            ['/contato', 'Contato'],
                        ];
                        foreach ($moreLinks as [$url, $label]):
                            ?>
                            <li>
                                <a href="<?= $url ?>" class="footer-link">
                                    <i class="fas fa-chevron-right"></i>
                                    <?= $label ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <!-- Publicações Recentes -->
            <div>
                <h3 class="footer-heading">Publicações Recentes</h3>
                <div class="space-y-4">
                    <?php if (!empty($recentPosts)): ?>
                        <?php foreach ($recentPosts as $post):
                            $thumb = 'https://via.placeholder.com/56x56/1e40af/ffffff?text=IMGD';
                            if (!empty($post['midias']) && is_array($post['midias'])) {
                                $m = reset($post['midias']);
                                $cam = $m['caminho_arquivo'] ?? $m['caminho'] ?? $m['url'] ?? '';
                                if ($cam) {
                                    $thumb = \App\Modules\Shared\Services\RecentPostsLoader::normalizeAssetPath($cam);
                                }
                            }
                            $published = !empty($post['publicado_em'])
                                ? date("d M, Y", strtotime($post['publicado_em'])) : '';
                            $postUrl = '/conteudo/' . ($post['slug'] ?? 'sem-slug');
                            $title = htmlspecialchars($post['titulo'] ?? 'Título indisponível');
                            ?>
                            <article class="flex items-start gap-3 group">
                                <a href="<?= $postUrl ?>" class="flex-shrink-0 w-12 h-12 rounded-lg overflow-hidden block">
                                    <img src="<?= $thumb ?>" alt="<?= $title ?>"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        loading="lazy" onerror="this.src='/imagens/padrao-sem-imagem.jpg';">
                                </a>
                                <div class="flex-1 min-w-0">
                                    <a href="<?= $postUrl ?>"
                                        class="text-[#e0dbd3] hover:text-[#fbbf24] transition-colors text-sm font-medium line-clamp-2 leading-snug"
                                        title="<?= $title ?>"><?= $title ?></a>
                                    <?php if ($published): ?>
                                        <p class="text-[#4a4535] text-[11px] font-mono mt-1 flex items-center gap-1">
                                            <i class="far fa-calendar-alt text-[#f59e0b]/50"></i>
                                            <time datetime="<?= date('Y-m-d', strtotime($post['publicado_em'])) ?>">
                                                <?= $published ?>
                                            </time>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <p class="text-[#4a4535] text-sm mb-2">Nenhuma publicação disponível.</p>
                            <a href="/conteudos?tipo=publicacao" class="text-[#f59e0b] hover:text-[#fbbf24] text-sm font-mono transition-colors">
                                Explorar publicações →
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer-bottom">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p>
                    &copy; <?= date('Y') ?>
                    <a href="/" class="text-[#d97706] hover:text-[#fbbf24] transition-colors">
                        Igreja Ministério da Graça de Deus
                    </a>
                    — Todos os direitos reservados.
                </p>
                <a href="/admin" target="_blank" rel="noopener noreferrer"
                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-white/[0.05] text-white/[0.07] hover:text-white/40 hover:border-white/10 transition-all opacity-20 hover:opacity-100"
                    aria-label="Painel administrativo">
                    <i class="fas fa-user-shield text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</footer>