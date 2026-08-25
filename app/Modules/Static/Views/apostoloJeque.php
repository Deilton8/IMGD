<?php ob_start(); ?>

<!-- Page Header — Swiper -->
<header class="relative h-screen overflow-hidden" role="banner" aria-label="Galeria Apóstolo Jeque">
    <div class="swiper carrossel-apostolo h-full">
        <div class="swiper-wrapper">
            <?php
            $slides = [
                ['/assets/img/bioAp.webp', 'Retrato oficial do Apóstolo Jeque', 'Retrato'],
                ['/assets/img/ap-1.webp', 'Apóstolo Jeque pregando na IMGD', 'Pregação'],
                ['/assets/img/ap-2.webp', 'Apóstolo Jeque em oração e ensino', 'Oração'],
                ['/assets/img/ap-3.webp', 'Apóstolo Jeque em ação social', 'Acção Social'],
                ['/assets/img/ap-4.webp', 'Apóstolo Jeque com liderança', 'Liderança'],
                ['/assets/img/ap-5.webp', 'Apóstolo Jeque abençoando membros', 'Bênção'],
            ];
            foreach ($slides as $i => [$src, $alt, $desc]):
                ?>
                <div class="swiper-slide" role="group" aria-label="Slide <?= $i + 1 ?> de <?= count($slides) ?>">
                    <img loading="lazy" src="<?= $src ?>" alt="<?= $alt ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0a0805]/85 via-[#0a0805]/35 to-[#0a0805]/15"></div>
                    <span class="sr-only"><?= $desc ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <div class="absolute inset-0 z-20 flex items-end pb-20 pointer-events-none">
        <div class="max-w-screen-xl mx-auto px-6 w-full">
            <div class="page-hero-tag pointer-events-auto w-fit mb-4">
                <i class="fas fa-cross text-[10px]"></i> Líder Espiritual
            </div>
            <h1 class="page-hero-title">Apóstolo<br><em>Jeque</em></h1>
            <p class="page-hero-subtitle">Líder espiritual e fundador do Ministério da Graça de Deus</p>
        </div>
    </div>
    <div class="absolute bottom-0 inset-x-0 h-24 bg-gradient-to-t from-[#f8f6f2] to-transparent z-10"></div>
</header>

<!-- Breadcrumb -->
<nav class="breadcrumb-bar">
    <div class="max-w-screen-xl mx-auto px-6">
        <ol class="breadcrumb">
            <li><a href="/"><i class="fas fa-home text-[#f59e0b] text-xs"></i><span>Início</span></a></li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><span class="breadcrumb-current">Apóstolo Jeque</span></li>
        </ol>
    </div>
</nav>

<!-- Intro -->
<section class="inner-section" style="background:#fff;">
    <div class="max-w-screen-xl mx-auto px-6 text-center max-w-3xl">
        <div class="section-eyebrow">Trajetória de Fé</div>
        <h2 class="section-title text-4xl md:text-5xl mb-6">Conheça Agostinho Justino Jeque</h2>
        <p class="text-[#6b6350] text-lg leading-relaxed mx-auto" style="max-width:42rem;">
            Um homem cuja vida foi transformada pelo poder de Deus e que hoje dedica-se integralmente ao ministério
            e serviço da comunidade, impactando milhares de vidas em Moçambique.
        </p>
        <div class="section-divider"></div>
    </div>
</section>

<!-- Biografia -->
<section class="inner-section bg-soft" id="biografia">
    <div class="max-w-screen-xl mx-auto px-6">
        <div class="grid lg:grid-cols-5 gap-10 items-start">

            <!-- Profile card (dark) -->
            <div class="lg:col-span-2">
                <div class="rounded-2xl overflow-hidden"
                    style="background:var(--ink-950); border:1px solid rgba(245,158,11,0.15);">
                    <!-- Avatar -->
                    <div class="relative">
                        <img loading="lazy" src="/assets/img/bioAp.webp" alt="Apóstolo Agostinho Justino Jeque"
                            class="w-full aspect-square object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0a0805] via-transparent to-transparent">
                        </div>
                    </div>
                    <!-- Info -->
                    <div class="p-6">
                        <h3 class="text-white text-xl font-display font-semibold mb-1"
                            style="font-family:'Cormorant Garamond',serif;">
                            Agostinho Justino Jeque
                        </h3>
                        <p class="text-[#d97706] text-xs font-mono tracking-widest uppercase mb-5">
                            Fundador · IMGD
                        </p>
                        <div class="space-y-3">
                            <?php
                            $infos = [
                                ['fas fa-calendar', 'Nascimento', '31 de Outubro de 1963'],
                                ['fas fa-map-marker-alt', 'Local', 'Maputo, Moçambique'],
                                ['fas fa-church', 'Ministério', 'Desde 2007'],
                            ];
                            foreach ($infos as [$icon, $label, $val]):
                                ?>
                                <div class="flex items-center gap-3 p-3 rounded-lg"
                                    style="background:rgba(255,255,255,0.04);">
                                    <i class="fas <?= substr($icon, 4) ?> text-[#f59e0b] text-xs w-4 text-center"></i>
                                    <div>
                                        <div class="text-white/40 text-[10px] font-mono uppercase tracking-wider">
                                            <?= $label ?></div>
                                        <div class="text-white text-sm"><?= $val ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Stats -->
                        <div class="stats-grid mt-5">
                            <div class="stat-item">
                                <div class="stat-number">+15</div>
                                <div class="stat-label">Anos</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">+500</div>
                                <div class="stat-label">Famílias</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="lg:col-span-3">
                <div class="section-eyebrow mb-4">Linha do Tempo</div>
                <h2 class="section-title text-3xl md:text-4xl mb-8">Trajetória Biográfica</h2>

                <div class="timeline">
                    <?php
                    $events = [
                        ['Nascimento', 'Infância', 'Nasceu na província de Lourenço Marques, atual <strong>Maputo</strong>, numa família humilde onde desde cedo demonstrou <strong>obediência e determinação</strong>.'],
                        ['1990', 'Empreendedor', 'Trabalhou como <strong>sucateiro, fornecedor de tecnologia e vendedor de produtos</strong>, desenvolvendo habilidades empreendedoras que seriam fundamentais para seu futuro ministério.'],
                        ['1995', 'Camionista', 'Contratado como <strong>camionista na empresa KFC</strong>, adquiriu experiência profissional e recursos financeiros que possibilitariam a fundação do ministério.'],
                        ['1998', 'Busca Espiritual', 'Começou o <strong>estudo diário da Bíblia Sagrada</strong>, buscando sabedoria e entendimento das escrituras, preparando-se para o chamado ministerial.'],
                        ['2007', 'Salvação & Fundação', 'Recebeu sua salvação espiritual através do <strong>Profeta T.B. Joshua</strong> na SCOAN, em Lagos, Nigéria. No mesmo ano fundou a <strong>Igreja Ministério da Graça de Deus</strong>.'],
                    ];
                    foreach ($events as [$year, $titles, $text]):
                        ?>
                        <div class="timeline-item scroll-reveal-item">
                            <div class="timeline-card">
                                <div class="timeline-year"><?= $year ?></div>
                                <h3><?= $titles ?></h3>
                                <p class="text-[#6b6350] text-sm leading-relaxed"><?= $text ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Encontro Transformador (dark section with background image) -->
<section class="relative overflow-hidden" style="min-height:500px;">
    <img loading="lazy" src="/assets/img/ap.webp" alt="Encontro espiritual"
        class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-br from-[#0a0805]/90 via-[#0a0805]/75 to-[#0a0805]/55"></div>
    <div class="relative z-10 max-w-screen-xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <div class="page-hero-tag mx-auto w-fit mb-4">Momento Decisivo</div>
            <h2 class="page-hero-title" style="font-size:clamp(2rem,5vw,3.5rem);">Encontro Transformador</h2>
            <p class="text-white/50 max-w-2xl mx-auto text-sm mt-3">
                O ponto de virada que definiu seu chamado e estabeleceu as bases para o Ministério da Graça de Deus
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
            <?php
            $steps = [
                ['fas fa-praying-hands', '1', 'Busca Espiritual', 'Frequentou diversas igrejas em Moçambique e realizou <strong>viagens a Israel</strong> em busca de profundidade espiritual e entendimento do seu chamado.'],
                ['fas fa-star', '2', 'Encontro Profético', 'Em <strong>2007</strong>, recebeu sua salvação espiritual através do <strong>Profeta T.B. Joshua</strong> na <strong>Sinagoga Igreja de Todas as Nações (SCOAN)</strong>, em Lagos, Nigéria.'],
                ['fas fa-church', '3', 'Fundação', 'Com recursos próprios como camionista, fundou o <strong>Ministério da Graça de Deus</strong>, estabelecendo as bases para transformar milhares de vidas.'],
            ];
            foreach ($steps as [$icon, $num, $titles, $text]):
                ?>
                <div class="countdown-card relative">
                    <div class="absolute -top-3 -right-3 w-8 h-8 rounded-full flex items-center justify-center text-xs font-mono font-bold text-[#0a0805]"
                        style="background:var(--gold-500);"><?= $num ?></div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4"
                        style="background:rgba(245,158,11,0.15);">
                        <i class="<?= $icon ?> text-[#fbbf24] text-lg"></i>
                    </div>
                    <h3 class="text-white text-lg font-display font-semibold mb-3"
                        style="font-family:'Cormorant Garamond',serif;"><?= $titles ?></h3>
                    <p class="text-white/55 text-sm leading-relaxed"><?= $text ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Central quote -->
        <div class="text-center mt-14 max-w-2xl mx-auto">
            <div class="apostolo-quote"
                style="background:rgb(255, 255, 255); border-left-color:rgba(245,158,11,0.5);">
                <p class="text-white">"O verdadeiro ministério nasce do encontro genuíno com Deus e se expressa no
                    serviço ao próximo."</p>
                <div class="text-[#fbbf24] text-xs font-mono tracking-widest uppercase mt-3">— Apóstolo Jeque</div>
            </div>
        </div>
    </div>
</section>

<!-- Impacto Social -->
<section class="inner-section bg-soft">
    <div class="max-w-screen-xl mx-auto px-6">
        <div class="text-center mb-14">
            <div class="section-eyebrow">Atuação Ministerial</div>
            <h2 class="section-title text-4xl md:text-5xl mb-4">Ministério e Impacto</h2>
            <div class="section-divider"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-10">
            <div class="impact-card">
                <div class="impact-card-icon" style="background:#fef2f2; color:#dc2626;"><i
                        class="fas fa-heartbeat text-xl"></i></div>
                <h3>Milagres e Curas</h3>
                <p>Testemunhos diários de cura física e emocional através da ministração da Palavra. Libertação de
                    opressões espirituais e restauração de vidas.</p>
                <div class="flex items-center justify-between mt-6 pt-4 border-t border-[#e0dbd3] text-sm">
                    <span class="text-[#9c9280]">Testemunhos documentados</span>
                    <span class="text-red-600 font-mono font-bold">+15 anos</span>
                </div>
            </div>
            <div class="impact-card">
                <div class="impact-card-icon" style="background:#f0fdf4; color:#16a34a;"><i
                        class="fas fa-hands-helping text-xl"></i></div>
                <h3>Visão Social</h3>
                <p>Suporte integral a famílias carenciadas, idosos, viúvas e crianças órfãs. Programa de recuperação e
                    reinserção social para jovens em situação de risco.</p>
                <div class="flex items-center justify-between mt-6 pt-4 border-t border-[#e0dbd3] text-sm">
                    <span class="text-[#9c9280]">Famílias impactadas</span>
                    <span class="text-green-600 font-mono font-bold">+500</span>
                </div>
            </div>
        </div>

        <!-- Ações grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php
            $acoes = [
                ['fas fa-graduation-cap', 'Educação', 'Bolsas de estudo e material escolar', '+200'],
                ['fas fa-home', 'Moradia', 'Construção e reforma de habitações', '+50'],
                ['fas fa-utensils', 'Alimentação', 'Cestas básicas e refeições mensais', 'Mensal'],
                ['fas fa-heart', 'Reabilitação', 'Recuperação e reinserção social', '+100'],
            ];
            foreach ($acoes as [$icon, $titles, $desc, $num]):
                ?>
                <div class="program-card text-center">
                    <div class="program-icon mx-auto">
                        <i class="<?= $icon ?>"></i>
                    </div>
                    <h4 class="font-display font-semibold text-[#1c1a12] text-lg mb-1"
                        style="font-family:'Cormorant Garamond',serif;"><?= $titles ?></h4>
                    <p class="text-[#9c9280] text-xs mb-3"><?= $desc ?></p>
                    <div class="font-mono text-[#d97706] font-bold text-sm"><?= $num ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Video Section -->
<section class="inner-section" style="background:#fff;">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-12">
            <div class="section-eyebrow">Testemunho</div>
            <h2 class="section-title text-4xl md:text-5xl mb-4">Mensagem e Ministração</h2>
            <div class="section-divider"></div>
        </div>

        <div class="video-card">
            <div class="video-embed">
                <iframe src="https://www.youtube.com/embed/0X5oHZD7YS8"
                    title="Apóstolo Agostinho Justino Jeque - Ministério da Graça de Deus" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen loading="lazy" aria-label="Vídeo do ministério do Apóstolo Jeque">
                </iframe>
            </div>
            <div class="video-card-body">
                <h3>Ministério da Graça de Deus — Testemunho Completo</h3>
                <p class="text-[#9c9280] text-xs">
                    Assista à mensagem inspiradora e ao testemunho do Apóstolo Jeque sobre a fundação e missão do
                    ministério.
                </p>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../Shared/Views/layout_public.php";
?>