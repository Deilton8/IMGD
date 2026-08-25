<!-- Publicações Recentes -->
<?php if (!empty($publicacoes)): ?>
    <section class="content-section" style="background: #fff;" aria-labelledby="publicacoes-titulo">
        <div class="max-w-screen-xl mx-auto px-6">

            <!-- Header -->
            <div class="text-center mb-14">
                <div class="section-eyebrow">Leitura &amp; Reflexão</div>
                <h2 id="publicacoes-titulo" class="section-title text-4xl md:text-5xl mb-4">
                    Publicações Recentes
                </h2>
                <div class="section-divider"></div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">

                <?php foreach ($publicacoes as $index => $pub):
                    $hasImages = false;
                    $hasVideo = false;
                    $hasAudio = false;
                    $hasPDF = false;
                    if (!empty($pub['midias'])) {
                        foreach ($pub['midias'] as $m) {
                            if ($m['tipo_arquivo'] === 'imagem')
                                $hasImages = true;
                            if ($m['tipo_arquivo'] === 'video')
                                $hasVideo = true;
                            if ($m['tipo_arquivo'] === 'audio')
                                $hasAudio = true;
                            if ($m['tipo_arquivo'] === 'pdf')
                                $hasPDF = true;
                        }
                    }
                    $slug = $pub['slug'];
                    $titulo = htmlspecialchars($pub['titulo']);
                    $conteudo = strip_tags($pub['conteudo']);
                    $wordCount = str_word_count($conteudo);
                    $readTime = max(1, ceil($wordCount / 200));
                    ?>

                    <article class="content-card publication-card" style="animation-delay:<?= $index * 0.1 ?>s">

                        <!-- Image area -->
                        <div class="content-card-img">
                            <?php if ($hasImages): ?>
                                <a href="/conteudo/<?= $slug ?>" class="block h-full" aria-label="Ver: <?= $titulo ?>">
                                    <div class="swiper publication-swiper h-full">
                                        <div class="swiper-wrapper">
                                            <?php foreach ($pub['midias'] as $m): ?>
                                                <?php if ($m['tipo_arquivo'] === 'imagem'): ?>
                                                    <div class="swiper-slide">
                                                        <img src="/<?= $m['caminho_arquivo'] ?>" alt="<?= $titulo ?>"
                                                            class="w-full h-full object-cover" loading="lazy">
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="swiper-pagination"></div>
                                    </div>
                                </a>
                            <?php else: ?>
                                <a href="/conteudo/<?= $slug ?>" class="block h-full">
                                    <div class="content-card-placeholder relative overflow-hidden">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-r from-transparent via-white/15 to-transparent animate-shimmer">
                                        </div>
                                        <i class="fas fa-newspaper text-white/70 text-4xl relative z-10"></i>
                                        <p class="text-white font-display text-lg font-semibold line-clamp-2 relative z-10 text-center px-4"
                                            style="font-family:'Cormorant Garamond',serif;"><?= $titulo ?></p>
                                    </div>
                                </a>
                            <?php endif; ?>

                            <!-- Overlay -->
                            <div class="img-overlay"></div>

                            <!-- Badges -->
                            <div class="absolute top-3 left-3 z-20 flex flex-wrap gap-1.5">
                                <?php if ($hasVideo): ?><span class="badge-pill badge-video"><i
                                            class="fas fa-video"></i>VÍDEO</span><?php endif; ?>
                                <?php if ($hasAudio): ?><span class="badge-pill badge-audio"><i
                                            class="fas fa-headphones"></i>ÁUDIO</span><?php endif; ?>
                                <?php if ($hasPDF): ?><span class="badge-pill badge-pdf"><i
                                            class="fas fa-file-pdf"></i>PDF</span><?php endif; ?>
                            </div>

                            <!-- Category -->
                            <?php if (!empty($pub['categoria'])): ?>
                                <div class="absolute top-3 right-3 z-20">
                                    <span
                                        class="inline-block bg-white/90 text-[#b45309] text-[10px] font-mono font-bold uppercase tracking-widest px-2.5 py-1 rounded-lg">
                                        <?= htmlspecialchars($pub['categoria']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <!-- Date chip -->
                            <?php if (!empty($pub['publicado_em'])): ?>
                                <div class="absolute bottom-3 left-3 z-20">
                                    <div class="date-chip">
                                        <div class="date-chip-day"><?= date("d", strtotime($pub['publicado_em'])) ?></div>
                                        <div class="date-chip-month"><?= date("M", strtotime($pub['publicado_em'])) ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Body -->
                        <div class="content-card-body">
                            <a href="/conteudo/<?= $slug ?>">
                                <h3 class="content-card-title"><?= $titulo ?></h3>
                            </a>
                            <p class="content-card-desc">
                                <?= strlen($conteudo) > 110 ? substr($conteudo, 0, 110) . '…' : $conteudo ?>
                            </p>

                            <!-- Meta -->
                            <div class="mt-4 space-y-1">
                                <?php if (!empty($pub['publicado_em'])): ?>
                                    <div class="meta-row">
                                        <span class="meta-icon"><i class="far fa-calendar"></i></span>
                                        <?= date("d/m/Y", strtotime($pub['publicado_em'])) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="meta-row">
                                    <span class="meta-icon"><i class="far fa-clock"></i></span>
                                    <?= $readTime ?> min de leitura
                                </div>
                            </div>

                            <div class="card-divider"></div>

                            <a href="/conteudo/<?= $slug ?>" class="card-cta" aria-label="Ler: <?= $titulo ?>">
                                <span>Ler Publicação</span>
                                <span class="cta-arrow"><i class="fas fa-arrow-right text-[#d97706] text-xs"></i></span>
                            </a>
                        </div>
                    </article>

                <?php endforeach; ?>

            </div>

            <!-- View all -->
            <?php if (!empty($publicacoes)): ?>
                <div class="text-center mt-14">
                    <a href="/conteudos?tipo=publicacao" class="view-all-btn-light">
                        Ver todas as publicações
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </section>
<?php endif; ?>