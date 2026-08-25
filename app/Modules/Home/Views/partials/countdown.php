<!-- Countdown -->
<?php if (!empty($proximo_evento)): ?>
    <?php
    $dataEvento = new DateTime($proximo_evento['data_inicio']);
    $dataAtual = new DateTime();
    $diferenca = $dataAtual->diff($dataEvento);
    $diasRestantes = $diferenca->days;
    $totalSegundos = $diferenca->days * 86400 + $diferenca->h * 3600 + $diferenca->i * 60 + $diferenca->s;
    $duracao = isset($proximo_evento['duracao_dias']) ? $proximo_evento['duracao_dias'] * 86400 : 2592000;
    $progresso = max(0, min(100, 100 - ($totalSegundos / $duracao * 100)));
    $eventoStatus = $totalSegundos < 0 ? 'passado' : ($totalSegundos < 86400 ? 'proximo' : 'futuro');
    ?>

    <section class="countdown-section bg-grain" aria-label="Próximo evento">

        <!-- Decorative orbs -->
        <div class="countdown-orb"
            style="width:400px;height:400px;background:rgba(245,158,11,0.06);top:-100px;right:-100px;animation-delay:0s;">
        </div>
        <div class="countdown-orb"
            style="width:300px;height:300px;background:rgba(245,158,11,0.04);bottom:-80px;left:-80px;animation-delay:-4s;">
        </div>

        <div class="max-w-screen-xl mx-auto px-6 relative z-10">

            <!-- Section header -->
            <div class="text-center mb-12">
                <div class="section-eyebrow" style="color:rgba(245,158,11,0.7);">
                    <span style="background:rgba(245,158,11,0.5);"></span>
                    Próximo Evento
                    <span style="background:rgba(245,158,11,0.5);"></span>
                </div>
            </div>

            <!-- Countdown Card -->
            <div class="countdown-card" role="region" aria-labelledby="evento-titulo" data-status="<?= $eventoStatus ?>"
                data-event-date="<?= $proximo_evento['data_inicio'] ?>">

                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 mb-10">

                    <!-- Event info -->
                    <div class="flex-1">
                        <!-- Status badge -->
                        <div class="mb-4">
                            <?php if ($eventoStatus === 'proximo'): ?>
                                <span
                                    class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[0.15em] uppercase text-green-300 bg-green-400/10 border border-green-400/20 px-3 py-1.5 rounded-full">
                                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>Em Breve
                                </span>
                            <?php elseif ($eventoStatus === 'passado'): ?>
                                <span
                                    class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[0.15em] uppercase text-white/40 bg-white/5 border border-white/10 px-3 py-1.5 rounded-full">
                                    <i class="fas fa-check-circle text-green-400/60"></i>Realizado
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center gap-2 text-[11px] font-mono tracking-[0.15em] uppercase text-[#fbbf24] bg-[#f59e0b]/10 border border-[#f59e0b]/20 px-3 py-1.5 rounded-full">
                                    <i class="fas fa-calendar-check"></i>Agendado
                                </span>
                            <?php endif; ?>
                        </div>

                        <h4 id="evento-titulo" class="text-white/40 text-sm font-mono tracking-widest uppercase mb-2">Evento
                            Destacado</h4>
                        <h5 class="text-white text-2xl md:text-3xl font-display font-semibold leading-tight mb-4"
                            style="font-family:'Cormorant Garamond',serif;">
                            <?= htmlspecialchars($proximo_evento['titulo']) ?>
                        </h5>

                        <div class="flex flex-wrap gap-3">
                            <div class="flex items-center gap-2 text-white/50 text-sm">
                                <i class="fas fa-map-marker-alt text-[#f59e0b]/60 text-xs"></i>
                                <?= htmlspecialchars($proximo_evento['local']) ?>
                            </div>
                            <div class="flex items-center gap-2 text-white/50 text-sm">
                                <i class="fas fa-clock text-[#f59e0b]/60 text-xs"></i>
                                <time datetime="<?= $proximo_evento['data_inicio'] ?>">
                                    <?= $dataEvento->format('d/m/Y \à\s H:i') ?>
                                </time>
                            </div>
                        </div>
                    </div>

                    <!-- CTA button -->
                    <a href="/conteudo/<?= $proximo_evento['slug'] ?>"
                        class="flex-shrink-0 inline-flex items-center gap-3 px-6 py-3 border border-[#f59e0b]/30 text-[#fbbf24] rounded-xl text-sm font-semibold hover:bg-[#f59e0b]/10 hover:border-[#f59e0b]/60 transition-all duration-300"
                        aria-label="Ver detalhes: <?= htmlspecialchars($proximo_evento['titulo']) ?>">
                        Ver Detalhes
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <!-- Timer units -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8" role="timer" aria-live="polite"
                    aria-label="Contagem regressiva">
                    <?php
                    $units = [
                        ['compact-days', str_pad($diferenca->days, 2, '0', STR_PAD_LEFT), 'Dias'],
                        ['compact-hours', str_pad($diferenca->h, 2, '0', STR_PAD_LEFT), 'Horas'],
                        ['compact-minutes', str_pad($diferenca->i, 2, '0', STR_PAD_LEFT), 'Minutos'],
                        ['compact-seconds', str_pad($diferenca->s, 2, '0', STR_PAD_LEFT), 'Segundos'],
                    ];
                    foreach ($units as [$id, $val, $label]):
                        ?>
                        <div class="countdown-unit-wrap text-center" data-unit="<?= strtolower($label) ?>">
                            <div id="<?= $id ?>" aria-label="<?= $label ?>"><?= $val ?></div>
                            <div class="countdown-unit-label"><?= $label ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Progress bar -->
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="text-white/30 text-xs font-mono tracking-widest uppercase">Tempo restante</span>
                        <span id="countdown-percentage"
                            class="text-[#fbbf24] text-xs font-mono font-bold"><?= round($progresso) ?>%</span>
                    </div>
                    <div class="w-full bg-white/[0.05] rounded-full h-[3px] overflow-hidden">
                        <div id="countdown-progress" class="h-full rounded-full transition-all duration-1000"
                            style="width:<?= $progresso ?>%; background: linear-gradient(90deg, #f59e0b, #fbbf24);"
                            role="progressbar" aria-valuenow="<?= $progresso ?>" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
<?php endif; ?>