<?php
ob_start();

$icones = [
    'imagem' => 'fas fa-images',
    'video'  => 'fas fa-video',
    'audio'  => 'fas fa-music',
    'pdf'    => 'fas fa-file-pdf',
    'outros' => 'fas fa-file',
];
$cores = [
    'imagem' => 'from-yellow-500 to-yellow-600',
    'video'  => 'from-blue-500 to-blue-600',
    'audio'  => 'from-green-500 to-green-600',
    'pdf'    => 'from-red-500 to-red-600',
    'outros' => 'from-gray-500 to-gray-600',
];
$nomes = [
    'imagem' => 'Fotos',
    'video'  => 'Vídeos',
    'audio'  => 'Áudios',
    'pdf'    => 'Documentos',
    'outros' => 'Outros Ficheiros',
];

$tipoIcon  = match($conteudo['tipo']) { 'sermao' => 'fa-bible', 'publicacao' => 'fa-newspaper', 'evento' => 'fa-calendar-alt', default => 'fa-file' };
$tipoLabel = match($conteudo['tipo']) { 'sermao' => 'Sermão', 'publicacao' => 'Publicação', 'evento' => 'Evento', default => ucfirst($conteudo['tipo']) };

// Hero image from media
$heroImg = null;
if (!empty($conteudo['midias'])) {
    foreach ($conteudo['midias'] as $m) {
        $t = $m['tipo_arquivo'] ?? '';
        if (str_contains($t, 'imagem') || str_contains($t, 'image')) {
            $heroImg = '/' . $m['caminho_arquivo'];
            break;
        }
    }
}

// Agrupar mídias por tipo
$mediaGroups = [];
if (!empty($conteudo['midias'])) {
    foreach ($conteudo['midias'] as $m) {
        $t = $m['tipo_arquivo'] ?? 'outros';
        $group = str_contains($t, 'imagem') || str_contains($t, 'image') ? 'imagem'
            : (str_contains($t, 'video') ? 'video'
            : (str_contains($t, 'audio') ? 'audio'
            : (str_contains($t, 'pdf')   ? 'pdf'
            : 'outros')));
        $mediaGroups[$group][] = $m;
    }
}
?>

<!-- Header da Página -->
<section class="sermon-show-header" role="banner">
    <div class="absolute inset-0 z-0">
        <?php if ($heroImg): ?>
            <img src="<?= $heroImg ?>" alt="" class="w-full h-full object-cover" style="filter:brightness(0.3) saturate(0.5);">
        <?php endif; ?>
    </div>
    <div class="relative z-10 max-w-screen-xl mx-auto px-6">
        <div class="page-hero-tag mb-4">
            <i class="fas <?= $tipoIcon ?> text-[10px]"></i> <?= $tipoLabel ?>
        </div>
        <h1 class="page-hero-title" style="font-size:clamp(2rem,5vw,4rem);">
            <?= htmlspecialchars($conteudo['titulo']) ?>
        </h1>

        <!-- Meta pills -->
        <div class="flex flex-wrap gap-3 mt-6">
            <?php
            $metaDate = $conteudo['data_inicio'] ?? $conteudo['publicado_em'] ?? $conteudo['data'] ?? null;
            if ($metaDate): ?>
                <div class="flex items-center gap-2 text-white/60 text-sm">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.08);">
                        <i class="far fa-calendar-alt text-[#fbbf24] text-sm"></i>
                    </div>
                    <div>
                        <div class="text-white/35 text-[10px] font-mono uppercase tracking-wider">
                            <?= $conteudo['tipo'] === 'evento' ? 'Início' : 'Data' ?>
                        </div>
                        <div class="text-white font-semibold"><?= date("d/m/Y", strtotime($metaDate)) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($conteudo['pregador'])): ?>
                <div class="flex items-center gap-2 text-white/60 text-sm">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.08);">
                        <i class="fas fa-user-tie text-[#fbbf24] text-sm"></i>
                    </div>
                    <div>
                        <div class="text-white/35 text-[10px] font-mono uppercase tracking-wider">Pregador</div>
                        <div class="text-white font-semibold"><?= htmlspecialchars($conteudo['pregador']) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($conteudo['local'])): ?>
                <div class="flex items-center gap-2 text-white/60 text-sm">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.08);">
                        <i class="fas fa-map-marker-alt text-[#fbbf24] text-sm"></i>
                    </div>
                    <div>
                        <div class="text-white/35 text-[10px] font-mono uppercase tracking-wider">Local</div>
                        <div class="text-white font-semibold"><?= htmlspecialchars($conteudo['local']) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($conteudo['data_fim'])): ?>
                <div class="flex items-center gap-2 text-white/60 text-sm">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.08);">
                        <i class="far fa-calendar-check text-[#fbbf24] text-sm"></i>
                    </div>
                    <div>
                        <div class="text-white/35 text-[10px] font-mono uppercase tracking-wider">Término</div>
                        <div class="text-white font-semibold"><?= date("d/m/Y H:i", strtotime($conteudo['data_fim'])) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($conteudo['categoria'])): ?>
                <div class="flex items-center gap-2 text-white/60 text-sm">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:rgba(255,255,255,0.08);">
                        <i class="fas fa-tag text-[#fbbf24] text-sm"></i>
                    </div>
                    <div>
                        <div class="text-white/35 text-[10px] font-mono uppercase tracking-wider">Categoria</div>
                        <div class="text-white font-semibold"><?= htmlspecialchars(ucfirst($conteudo['categoria'])) ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Breadcrumb -->
<nav class="breadcrumb-bar" aria-label="Navegação">
    <div class="max-w-screen-xl mx-auto px-6">
        <ol class="breadcrumb">
            <li><a href="/"><i class="fas fa-home text-[#f59e0b] text-xs"></i><span>Início</span></a></li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><a href="/conteudos">Conteúdos</a></li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><span class="breadcrumb-current"><?= htmlspecialchars($conteudo['titulo']) ?></span></li>
        </ol>
    </div>
</nav>

<!-- Corpo principal -->
<main class="inner-section bg-soft">
    <div class="max-w-screen-xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            <!-- Conteúdo principal -->
            <div class="lg:col-span-2 space-y-10">

                <!-- Texto -->
                <?php if (!empty($conteudo['conteudo'])): ?>
                <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="prose prose-lg max-w-none text-gray-800 leading-relaxed whitespace-pre-wrap">
                        <?= nl2br(htmlspecialchars($conteudo['conteudo'])) ?>
                    </div>
                </section>
                <?php endif; ?>

                <!-- Mídias agrupadas -->
                <?php foreach ($mediaGroups as $tipo => $items): ?>
                    <section>
                        <h2 class="flex items-center gap-3 text-xl font-bold text-gray-900 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br <?= $cores[$tipo] ?? $cores['outros'] ?> flex items-center justify-center">
                                <i class="<?= $icones[$tipo] ?? $icones['outros'] ?> text-white text-sm"></i>
                            </div>
                            <?= $nomes[$tipo] ?? 'Outros' ?>
                            <span class="ml-auto text-sm font-normal text-gray-400"><?= count($items) ?> ficheiro(s)</span>
                        </h2>

                        <?php if ($tipo === 'audio'): ?>
                            <div class="space-y-4">
                                <?php foreach ($items as $m): ?>
                                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                                        <p class="text-sm font-medium text-gray-700 mb-2"><?= htmlspecialchars($m['nome_arquivo'] ?? 'Áudio') ?></p>
                                        <audio controls class="w-full">
                                            <source src="/<?= htmlspecialchars($m['caminho_arquivo']) ?>" type="<?= htmlspecialchars($m['tipo_mime'] ?? 'audio/mpeg') ?>">
                                        </audio>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php elseif ($tipo === 'video'): ?>
                            <div class="space-y-4">
                                <?php foreach ($items as $m): ?>
                                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                                        <p class="text-sm font-medium text-gray-700 mb-2"><?= htmlspecialchars($m['nome_arquivo'] ?? 'Vídeo') ?></p>
                                        <video controls class="w-full rounded-lg">
                                            <source src="/<?= htmlspecialchars($m['caminho_arquivo']) ?>" type="<?= htmlspecialchars($m['tipo_mime'] ?? 'video/mp4') ?>">
                                        </video>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php elseif ($tipo === 'imagem'): ?>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                <?php foreach ($items as $m): ?>
                                    <a href="/<?= htmlspecialchars($m['caminho_arquivo']) ?>" target="_blank">
                                        <img src="/<?= htmlspecialchars($m['caminho_arquivo']) ?>"
                                             alt="<?= htmlspecialchars($m['nome_arquivo'] ?? '') ?>"
                                             class="w-full h-40 object-cover rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                    </a>
                                <?php endforeach; ?>
                            </div>

                        <?php else: ?>
                            <div class="space-y-3">
                                <?php foreach ($items as $m): ?>
                                    <a href="/<?= htmlspecialchars($m['caminho_arquivo']) ?>" target="_blank"
                                        class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-100 hover:border-[#a67c52] hover:shadow-sm transition-all group">
                                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br <?= $cores[$tipo] ?? $cores['outros'] ?> flex items-center justify-center flex-shrink-0">
                                            <i class="<?= $icones[$tipo] ?? $icones['outros'] ?> text-white text-sm"></i>
                                        </div>
                                        <span class="font-medium text-gray-700 group-hover:text-[#a67c52] transition-colors truncate">
                                            <?= htmlspecialchars($m['nome_arquivo'] ?? 'Ficheiro') ?>
                                        </span>
                                        <i class="fas fa-download text-gray-400 group-hover:text-[#a67c52] ml-auto text-sm transition-colors"></i>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            </div>

            <!-- Sidebar -->
            <aside class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4 sticky top-6">
                    <h3 class="font-bold text-gray-900 border-b border-gray-100 pb-3">Informações</h3>

                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Tipo</span>
                        <span class="font-semibold text-gray-800"><?= $tipoLabel ?></span>
                    </div>

                    <?php if ($metaDate ?? null): ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500"><?= $conteudo['tipo'] === 'evento' ? 'Início' : 'Data' ?></span>
                        <span class="font-semibold text-gray-800"><?= date("d/m/Y", strtotime($metaDate)) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($conteudo['data_fim'])): ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Término</span>
                        <span class="font-semibold text-gray-800"><?= date("d/m/Y H:i", strtotime($conteudo['data_fim'])) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($conteudo['pregador'])): ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Pregador</span>
                        <span class="font-semibold text-gray-800"><?= htmlspecialchars($conteudo['pregador']) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($conteudo['local'])): ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Local</span>
                        <span class="font-semibold text-gray-800 text-right max-w-[55%]"><?= htmlspecialchars($conteudo['local']) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($conteudo['categoria'])): ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Categoria</span>
                        <span class="font-semibold text-gray-800"><?= htmlspecialchars(ucfirst($conteudo['categoria'])) ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="pt-4 border-t border-gray-100">
                        <a href="/conteudos"
                            class="flex items-center gap-2 text-sm font-medium text-[#a67c52] hover:underline">
                            <i class="fas fa-arrow-left text-xs"></i>
                            Voltar à lista
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../../Shared/Views/layout_public.php";
?>
