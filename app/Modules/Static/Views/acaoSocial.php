<?php ob_start(); ?>

<!-- Page Hero — Swiper -->
<header class="relative h-screen overflow-hidden" role="banner">
    <div class="swiper carrossel-header h-full">
        <div class="swiper-wrapper">
            <?php
            $slides = [
                ['/assets/img/acao-social.webp', 'Distribuição de alimentos'],
                ['/assets/img/doacao-1.webp', 'Construção de moradias'],
                ['/assets/img/doacao-2.webp', 'Crianças beneficiadas'],
                ['/assets/img/doacao-3.webp', 'Voluntários em ação'],
                ['/assets/img/doacao-4.webp', 'Projetos sociais'],
                ['/assets/img/doacao-5.webp', 'Comunidade unida'],
                ['/assets/img/doacao-6.webp', 'Apoio comunitário'],
            ];
            foreach ($slides as [$src, $alt]):
                ?>
                <div class="swiper-slide">
                    <img src="<?= $src ?>" alt="<?= $alt ?>" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0a0805]/85 via-[#0a0805]/40 to-[#0a0805]/20"></div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <div class="absolute inset-0 z-20 flex items-end pb-20 pointer-events-none">
        <div class="max-w-screen-xl mx-auto px-6 w-full">
            <div class="page-hero-tag pointer-events-auto w-fit mb-4">
                <i class="fas fa-hands-helping text-[10px]"></i>
                Transformando Vidas com Amor
            </div>
            <h1 class="page-hero-title">Acção<br><em>Social</em></h1>
            <p class="page-hero-subtitle">Transformando vidas através do amor e compaixão cristã</p>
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
            <li><span class="breadcrumb-current">Acção Social</span></li>
        </ol>
    </div>
</nav>

<!-- Intro -->
<main id="conteudo">
    <section class="inner-section" style="background:#fff;">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto">
                <div class="section-eyebrow">Nossas Iniciativas</div>
                <h2 class="section-title text-4xl md:text-5xl mb-6">Fé em Acção</h2>
                <p class="text-[#6b6350] text-lg leading-relaxed">
                    Na <strong class="text-[#b45309]">Igreja Ministério da Graça de Deus</strong>, acreditamos que a fé
                    deve ser demonstrada através de ações concretas de amor e serviço à comunidade.
                    Nossos programas sociais são expressões tangíveis do coração de Cristo pelos necessitados.
                </p>
                <div class="section-divider"></div>
            </div>
        </div>
    </section>

    <!-- Programas Sociais -->
    <section class="inner-section bg-soft">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="text-center mb-14">
                <div class="section-eyebrow">Nossas Iniciativas</div>
                <h2 class="section-title text-4xl md:text-5xl mb-4">Programas Sociais</h2>
                <div class="section-divider"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <?php
                $programas = [
                    [
                        'fas fa-child',
                        'Apoio a Órfãos',
                        'Fornecemos suporte integral a crianças órfãs, incluindo educação, alimentação, cuidados de saúde e apoio psicológico.',
                        ['Bolsas de estudo', 'Acompanhamento nutricional', 'Apoio psicológico', 'Atividades recreativas']
                    ],
                    [
                        'fas fa-female',
                        'Apoio a Viúvas',
                        'Programas de capacitação e apoio emocional para viúvas, ajudando-as a reconstruir suas vidas com dignidade e esperança.',
                        ['Cursos profissionalizantes', 'Apoio emocional', 'Microcrédito', 'Rede de apoio']
                    ],
                    [
                        'fas fa-home',
                        'Construção de Moradias',
                        'Projetos de construção e reforma de habitações para famílias em situação de vulnerabilidade social.',
                        ['Construção de casas', 'Reformas estruturais', 'Melhorias habitacionais', 'Mobília básica']
                    ],
                    [
                        'fas fa-utensils',
                        'Distribuição de Alimentos',
                        'Campanhas regulares de distribuição de cestas básicas e refeições para famílias carentes da comunidade.',
                        ['Cestas básicas mensais', 'Refeições comunitárias', 'Sopão solidário', 'Kits higiene']
                    ],
                ];
                foreach ($programas as [$icon, $titles, $desc, $items]):
                    ?>
                    <div class="program-card">
                        <div class="program-icon"><i class="<?= $icon ?>"></i></div>
                        <h3 class="font-display text-2xl font-semibold text-[#1c1a12] mb-3"
                            style="font-family:'Cormorant Garamond',serif;">
                            <?= $titles ?>
                        </h3>
                        <p class="text-[#6b6350] text-sm leading-relaxed mb-5"><?= $desc ?></p>
                        <ul class="space-y-1.5">
                            <?php foreach ($items as $item): ?>
                                <li class="program-check"><?= $item ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Vídeos -->
    <section class="inner-section" style="background:#fff;">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="text-center mb-14">
                <div class="section-eyebrow">Registos em Vídeo</div>
                <h2 class="section-title text-4xl md:text-5xl mb-4">Nossas Ações em Vídeo</h2>
                <div class="section-divider"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                <?php
                $videos = [
                    ['TbaYRuHpqUY', 'APÓSTOLO JEQUE PARTICIPANDO NAS OBRAS DE CARIDADE SCOAN – NIGÉRIA', '15 Dez 2024'],
                    ['_F6vlxreJhg', 'OBRA DE CARIDADE - Executada Pela IMGD', '10 Nov 2024'],
                    ['LZMTZfBh28k', 'QUE TUDO SEJA FEITO COM AMOR - IMGD Caridade', '05 Out 2024'],
                    ['WohPC_G6n1Y', 'O AMOR - Cinco crianças órfãs recebem nova casa da IMGD', '20 Set 2024'],
                    ['NVu2iuckVtI', 'CASAS CONSTRUÍDAS A FAVOR DOS NECESSITADOS', '15 Ago 2024'],
                    ['SULOlzzRUAY', 'OBRAS DE CARIDADE LEVADA ACABO PELA IMGD E APÓSTOLO JEQUE', '10 Jul 2024'],
                ];
                foreach ($videos as [$id, $titles, $date]):
                    ?>
                    <div class="video-card">
                        <div class="video-embed">
                            <iframe src="https://www.youtube.com/embed/<?= $id ?>?rel=0&modestbranding=1"
                                title="<?= htmlspecialchars($titles) ?>" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen loading="lazy"></iframe>
                        </div>
                        <div class="video-card-body">
                            <h3><?= $titles ?></h3>
                            <div class="flex items-center gap-3 text-[#9c9280] text-xs">
                                <span class="flex items-center gap-1"><i
                                        class="fas fa-calendar-day text-[#f59e0b]"></i><?= $date ?></span>
                                <span class="flex items-center gap-1"><i
                                        class="fab fa-youtube text-red-500"></i>YouTube</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center">
                <a href="https://www.youtube.com/@imgdvideos" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 px-8 py-4 rounded-xl font-semibold text-white bg-red-600 hover:bg-red-700 transition-all hover:-translate-y-1 hover:shadow-xl text-sm">
                    <i class="fab fa-youtube text-lg"></i>
                    Inscreva-se no Canal
                    <i class="fas fa-external-link-alt text-xs opacity-70"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Como Ajudar -->
    <section class="inner-section bg-soft">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="text-center mb-14">
                <div class="section-eyebrow">Participe</div>
                <h2 class="section-title text-4xl md:text-5xl mb-4">Como Você Pode Ajudar</h2>
                <div class="section-divider"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <?php
                $ajudas = [
                    [
                        'fas fa-hand-holding-usd',
                        'Doações Financeiras',
                        'Sua contribuição financeira ajuda a manter nossos programas sociais e alcançar mais pessoas necessitadas.',
                        ['Transferência bancária', 'Transferências mobile', 'Doação recorrente', 'Campanhas especiais'],
                        '#16a34a'
                    ],
                    [
                        'fas fa-box',
                        'Doações de Materiais',
                        'Alimentos, roupas, materiais de construção e outros itens são essenciais para nossas ações.',
                        ['Cestas básicas', 'Roupas e calçados', 'Materiais construção', 'Produtos higiene'],
                        '#2563eb'
                    ],
                    [
                        'fas fa-users',
                        'Voluntariado',
                        'Doe seu tempo e talento participando ativamente das nossas ações sociais como voluntário.',
                        ['Ações comunitárias', 'Capacitação', 'Eventos especiais', 'Suporte administrativo'],
                        '#7c3aed'
                    ],
                ];
                foreach ($ajudas as [$icon, $titles, $desc, $items, $color]):
                    ?>
                    <div class="impact-card">
                        <div class="impact-card-icon" style="background:<?= $color ?>1a; color:<?= $color ?>;">
                            <i class="<?= $icon ?> text-xl"></i>
                        </div>
                        <h3><?= $titles ?></h3>
                        <p><?= $desc ?></p>
                        <ul class="mt-4 space-y-1">
                            <?php foreach ($items as $i): ?>
                                <li class="program-check"><?= $i ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="inner-section" style="background:#fff;">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="cta-section">
                <div style="position:relative;z-index:2;">
                    <h2>Faça Parte Desta<br><em
                            style="color:rgba(255,255,255,0.75);font-style:italic;">Transformação</em></h2>
                    <p>Sua ajuda pode transformar vidas e fazer a diferença na nossa comunidade. Seja parte desta missão
                        de amor e compaixão.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="/contato" class="cta-btn-white">
                            <i class="fas fa-hands-holding-child"></i>
                            Quero Ajudar Agora
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                        <a href="/sobre-imgd" class="cta-btn-outline">
                            <i class="fas fa-church"></i>
                            Conheça a IMGD
                        </a>
                    </div>
                    <p
                        style="color:rgba(255,255,255,0.45); font-size:0.75rem; margin-top:2rem; font-family:'Space Mono',monospace;">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Todas as doações são fiscalizadas e aplicadas integralmente em projetos sociais
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../Shared/Views/layout_public.php";
?>