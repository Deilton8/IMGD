<?php ob_start(); ?>

<!-- Page Hero -->
<section class="page-hero" role="banner">
    <div class="page-hero-content max-w-screen-xl mx-auto px-6">
        <div class="page-hero-tag"><i class="fas fa-layer-group text-[10px]"></i> Conteúdos</div>
        <h1 class="page-hero-title">Conteúdos</h1>
        <p class="page-hero-subtitle">Sermões, publicações e eventos que edificam e inspiram</p>
    </div>
</section>

<!-- Breadcrumb -->
<nav class="breadcrumb-bar" aria-label="Navegação">
    <div class="max-w-screen-xl mx-auto px-6">
        <ol class="breadcrumb">
            <li><a href="/"><i class="fas fa-home text-[#f59e0b] text-xs"></i><span>Início</span></a></li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><span class="breadcrumb-current">Conteúdos</span></li>
        </ol>
    </div>
</nav>

<!-- Main -->
<main class="inner-section bg-soft">
    <div class="max-w-screen-xl mx-auto px-6">

        <!-- Filtros por tipo -->
        <div class="text-center mb-12">
            <div class="section-eyebrow">Palavra &amp; Comunidade</div>
            <h2 class="section-title text-4xl md:text-5xl mb-4">Explore Nossos Conteúdos</h2>
            <p class="text-[#6b6350] text-base max-w-xl mx-auto mb-8">
                Encontre sermões, publicações e eventos que fortalecem sua jornada espiritual.
            </p>
            <div class="flex flex-wrap justify-center gap-2" x-data="{ active: '<?= htmlspecialchars($filters['tipo'] ?? 'all') ?>' }">
                <?php
                $filterOptions = [
                    ['all',        'fas fa-layer-group', 'Todos'],
                    ['sermao',     'fas fa-bible',        'Sermões'],
                    ['publicacao', 'fas fa-newspaper',    'Publicações'],
                    ['evento',     'fas fa-calendar-alt', 'Eventos'],
                ];
                foreach ($filterOptions as [$val, $icon, $label]):
                    $url = $val === 'all' ? '/conteudos' : "/conteudos?tipo={$val}";
                ?>
                    <a href="<?= $url ?>"
                        class="filter-btn <?= ($filters['tipo'] ?? '') === $val || ($val === 'all' && empty($filters['tipo'])) ? 'active' : '' ?>">
                        <i class="<?= $icon ?> text-xs"></i> <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Grid de conteúdos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php if (!empty($conteudos)): ?>
                <?php foreach ($conteudos as $index => $item):
                    $hasAudio = $hasVideo = $hasPdf = $hasImage = false;
                    foreach ($item['midias'] ?? [] as $m) {
                        $t = $m['tipo_arquivo'] ?? '';
                        if (str_contains($t, 'audio')) $hasAudio = true;
                        if (str_contains($t, 'video')) $hasVideo = true;
                        if (str_contains($t, 'pdf'))   $hasPdf   = true;
                        if (str_contains($t, 'imagem') || str_contains($t, 'image')) $hasImage = true;
                    }
                    $date = $item['data_inicio'] ?? $item['publicado_em'] ?? $item['data'] ?? null;
                    $tipoIco = match($item['tipo']) { 'sermao' => 'fa-bible', 'publicacao' => 'fa-newspaper', 'evento' => 'fa-calendar-alt', default => 'fa-file' };
                    $preview = strlen(strip_tags((string)$item['conteudo'])) > 100
                        ? substr(strip_tags($item['conteudo']), 0, 100) . '…'
                        : strip_tags((string)$item['conteudo']);
                ?>
                <article class="content-card" style="animation-delay:<?= $index * 0.08 ?>s">

                    <!-- Imagem / Placeholder -->
                    <div class="content-card-img">
                        <?php if ($hasImage): ?>
                            <a href="/conteudo/<?= htmlspecialchars($item['slug']) ?>" class="block h-full">
                                <?php foreach ($item['midias'] as $m): ?>
                                    <?php if (str_contains($m['tipo_arquivo'] ?? '', 'imagem') || str_contains($m['tipo_arquivo'] ?? '', 'image')): ?>
                                        <img src="/<?= htmlspecialchars($m['caminho_arquivo']) ?>"
                                             alt="<?= htmlspecialchars($item['titulo']) ?>"
                                             class="w-full h-full object-cover" loading="lazy">
                                        <?php break; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </a>
                        <?php else: ?>
                            <a href="/conteudo/<?= htmlspecialchars($item['slug']) ?>" class="block h-full">
                                <div class="content-card-placeholder relative overflow-hidden">
                                    <i class="fas <?= $tipoIco ?> text-white/70 text-4xl relative z-10"></i>
                                    <p class="text-white font-display text-base font-semibold line-clamp-2 relative z-10 text-center px-4"
                                       style="font-family:'Cormorant Garamond',serif;">
                                        <?= htmlspecialchars($item['titulo']) ?>
                                    </p>
                                </div>
                            </a>
                        <?php endif; ?>

                        <div class="img-overlay"></div>

                        <!-- Badge de tipo -->
                        <div class="absolute top-3 left-3 z-20 flex flex-wrap gap-1.5">
                            <span class="badge-pill" style="background:rgba(0,0,0,0.5)">
                                <i class="fas <?= $tipoIco ?>"></i>
                                <?= match($item['tipo']) { 'sermao' => 'SERMÃO', 'publicacao' => 'PUBLICAÇÃO', 'evento' => 'EVENTO', default => strtoupper($item['tipo']) } ?>
                            </span>
                            <?php if ($hasAudio): ?><span class="badge-pill badge-audio"><i class="fas fa-headphones"></i>ÁUDIO</span><?php endif; ?>
                            <?php if ($hasVideo): ?><span class="badge-pill badge-video"><i class="fas fa-video"></i>VÍDEO</span><?php endif; ?>
                            <?php if ($hasPdf):   ?><span class="badge-pill badge-pdf"><i class="fas fa-file-alt"></i>PDF</span><?php endif; ?>
                        </div>

                        <!-- Data chip -->
                        <?php if ($date): ?>
                            <div class="absolute bottom-3 right-3 z-20">
                                <div class="date-chip">
                                    <div class="date-chip-day"><?= date("d", strtotime($date)) ?></div>
                                    <div class="date-chip-month"><?= date("M", strtotime($date)) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Body do card -->
                    <div class="content-card-body">
                        <a href="/conteudo/<?= htmlspecialchars($item['slug']) ?>">
                            <h3 class="content-card-title"><?= htmlspecialchars($item['titulo']) ?></h3>
                        </a>
                        <?php if ($preview): ?>
                            <p class="content-card-desc"><?= htmlspecialchars($preview) ?></p>
                        <?php endif; ?>

                        <div class="mt-4 space-y-1">
                            <?php if ($date): ?>
                                <div class="meta-row">
                                    <span class="meta-icon"><i class="far fa-calendar"></i></span>
                                    <?= date("d/m/Y", strtotime($date)) ?>
                                    <?php if ($item['tipo'] === 'evento' && !empty($item['data_fim'])): ?>
                                        – <?= date("d/m/Y", strtotime($item['data_fim'])) ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($item['pregador'])): ?>
                                <div class="meta-row">
                                    <span class="meta-icon"><i class="fas fa-user"></i></span>
                                    <?= htmlspecialchars($item['pregador']) ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($item['local'])): ?>
                                <div class="meta-row">
                                    <span class="meta-icon"><i class="fas fa-map-marker-alt"></i></span>
                                    <?= htmlspecialchars($item['local']) ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($item['categoria'])): ?>
                                <div class="meta-row">
                                    <span class="meta-icon"><i class="fas fa-tag"></i></span>
                                    <?= htmlspecialchars(ucfirst($item['categoria'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <a href="/conteudo/<?= htmlspecialchars($item['slug']) ?>"
                            class="content-card-cta mt-4 inline-flex items-center gap-2">
                            <?= $item['tipo'] === 'evento' ? 'Ver evento' : ($item['tipo'] === 'publicacao' ? 'Ler mais' : 'Ver sermão') ?>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-20 text-gray-400">
                    <i class="fas fa-box-open text-5xl mb-4 block"></i>
                    <p class="text-lg font-medium">Nenhum conteúdo disponível no momento.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Paginação -->
        <?php if (!empty($pagination['pages']) && $pagination['pages'] > 1): ?>
            <div class="flex justify-center gap-2 mt-12">
                <?php for ($p = 1; $p <= $pagination['pages']; $p++): ?>
                    <?php
                    $tipoParam = !empty($filters['tipo']) ? "&tipo={$filters['tipo']}" : '';
                    ?>
                    <a href="/conteudos?page=<?= $p ?><?= $tipoParam ?>"
                        class="w-10 h-10 flex items-center justify-center rounded-full border font-semibold text-sm transition-all
                        <?= $p === ($pagination['page'] ?? 1) ? 'bg-[#a67c52] text-white border-[#a67c52]' : 'border-gray-300 text-gray-700 hover:border-[#a67c52] hover:text-[#a67c52]' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../../Shared/Views/layout_public.php";
?>
