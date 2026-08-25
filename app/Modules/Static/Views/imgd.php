<?php ob_start(); ?>

<!-- Page Header — Swiper -->
<header class="relative h-screen overflow-hidden" role="banner">
    <div class="swiper carrossel-imgd h-full">
        <div class="swiper-wrapper">
            <?php
            $slides = [
                ['/assets/img/imgd.webp', 'Comunidade da IMGD em culto'],
                ['/assets/img/ap-1.webp', 'Comunidade da IMGD em adoração'],
                ['/assets/img/ap-3.webp', 'Comunidade da IMGD reunida'],
                ['/assets/img/ap-4.webp', 'Momentos de louvor na IMGD'],
            ];
            foreach ($slides as [$src, $alt]):
                ?>
                <div class="swiper-slide">
                    <img loading="lazy" src="<?= $src ?>" alt="<?= $alt ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0a0805]/85 via-[#0a0805]/40 to-[#0a0805]/20"></div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- Overlay content -->
    <div class="absolute inset-0 z-20 flex items-end pb-20 pointer-events-none">
        <div class="max-w-screen-xl mx-auto px-6 w-full">
            <div class="page-hero-tag pointer-events-auto w-fit mb-4">
                <i class="fas fa-church text-[10px]"></i>
                Matola, Moçambique
            </div>
            <h1 class="page-hero-title">
                Igreja Ministério<br><em>da Graça de Deus</em>
            </h1>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-[#f8f6f2] to-transparent z-10"></div>
</header>

<!-- Breadcrumb -->
<nav class="breadcrumb-bar" aria-label="Navegação">
    <div class="max-w-screen-xl mx-auto px-6">
        <ol class="breadcrumb">
            <li><a href="/"><i class="fas fa-home text-[#f59e0b] text-xs"></i><span>Início</span></a></li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><a href="/sobre-imgd" class="breadcrumb-current">Sobre</a></li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><span class="breadcrumb-current" aria-current="page">IMGD</span></li>
        </ol>
    </div>
</nav>

<!-- Intro -->
<section class="inner-section" style="background:#fff;">
    <div class="max-w-screen-xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto">
            <div class="section-eyebrow">A Nossa Comunidade</div>
            <h2 class="section-title text-4xl md:text-5xl mb-6">Sobre a IMGD</h2>
            <p class="text-[#6b6350] text-lg leading-relaxed">
                A <strong class="text-[#b45309]">Igreja Ministério da Graça de Deus</strong>, localizada na
                <strong>Av. Joaquim Chissano, nº 58, Bairro da Matola H, Matola, Moçambique</strong>,
                é uma comunidade cristã vibrante dedicada à pregação do Evangelho e à transformação de vidas
                através do amor de Jesus Cristo.
            </p>
            <div class="section-divider"></div>
        </div>
    </div>
</section>

<!-- História da Fundação -->
<section class="inner-section bg-soft" id="historia">
    <div class="max-w-screen-xl mx-auto px-6">
        <div class="text-center mb-14">
            <div class="section-eyebrow">Origens</div>
            <h2 class="section-title text-4xl md:text-5xl mb-4">Nossa História</h2>
            <div class="section-divider"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Fundador card (image overlay) -->
            <div class="relative rounded-2xl overflow-hidden min-h-[420px] shadow-xl">
                <img loading="lazy" src="/assets/img/bioAp.webp" alt="Apóstolo Agostinho Justino Jeque"
                    class="absolute inset-0 w-full h-full object-cover object-top">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0a0805]/90 via-[#0a0805]/30 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-8 z-10">
                    <div class="apostolo-info-tag w-fit mb-3">
                        <i class="fas fa-cross text-[10px]"></i>Fundador
                    </div>
                    <h3 class="text-white text-2xl font-display font-semibold"
                        style="font-family:'Cormorant Garamond',serif;">
                        Apóstolo Agostinho Justino Jeque
                    </h3>
                    <p class="text-white/50 text-sm mt-1">Pregador fiel da Palavra de Deus</p>
                    <div class="flex gap-4 mt-5">
                        <div class="stat-item">
                            <div class="stat-number text-2xl">2007</div>
                            <div class="stat-label">Fundação</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number text-2xl">SCOAN</div>
                            <div class="stat-label">Libertação</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Text -->
            <div class="flex flex-col justify-center gap-4">
                <?php
                $histItems = [
                    ['fas fa-cross', 'A igreja foi fundada pelo <strong>Apóstolo Agostinho Justino Jeque</strong>, após sua libertação na <strong>Sinagoga Igreja de Todas as Nações (SCOAN)</strong>, onde Deus usou o <strong>Profeta T.B. Joshua</strong> para restaurar e direcionar o seu chamado ministerial.'],
                    ['fas fa-seedling', 'Esta experiência marcante de libertação e encontro com Deus tornou-se o alicerce sobre o qual o Apóstolo Jeque construiu um ministério dedicado à pregação fiel da Palavra de Deus e à transformação de vidas.'],
                    ['fas fa-church', 'Desde a sua fundação, o Apóstolo Jeque tem se dedicado incansavelmente ao ministério, sendo um pregador fiel da Palavra de Deus e comprometido com a edificação da fé cristã genuína em Moçambique.'],
                ];
                foreach ($histItems as [$icon, $text]):
                    ?>
                    <div
                        class="flex items-start gap-4 p-4 bg-white border border-[#e0dbd3] rounded-xl hover:border-[#fcd34d] transition-colors">
                        <div class="w-9 h-9 flex-shrink-0 bg-[#fef3c7] rounded-lg flex items-center justify-center">
                            <i class="fas <?= $icon ?> text-[#d97706] text-sm"></i>
                        </div>
                        <p class="text-[#4a4535] text-sm leading-relaxed"><?= $text ?></p>
                    </div>
                <?php endforeach; ?>

                <!-- Stats row -->
                <div class="stats-grid mt-4" style="background:var(--ink-950); border-radius:16px; padding:1.5rem;">
                    <div class="stat-item">
                        <div class="stat-number">+15</div>
                        <div class="stat-label">Anos de Ministério</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">+1K</div>
                        <div class="stat-label">Vidas Transformadas</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">2007</div>
                        <div class="stat-label">Fundação</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Missão e Visão -->
<section class="inner-section" style="background:#fff;">
    <div class="max-w-screen-xl mx-auto px-6">
        <div class="text-center mb-14">
            <div class="section-eyebrow">Propósito</div>
            <h2 class="section-title text-4xl md:text-5xl mb-4">Missão e Visão</h2>
            <div class="section-divider"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Missão -->
            <div class="mission-card">
                <div class="section-eyebrow mb-3">Propósito</div>
                <h3>Nossa Missão</h3>
                <p class="text-[#6b6350] text-sm leading-relaxed mb-6">
                    <strong class="text-[#b45309]">Proclamar o Evangelho de Jesus Cristo</strong>,
                    fazer discípulos de todas as nações, batizando-os em nome do Pai, do Filho e do Espírito Santo,
                    e ensinando-os a obedecer a tudo o que Cristo ordenou. Buscamos viver em
                    <strong class="text-[#b45309]">amor e comunhão</strong>, servindo à comunidade e ao próximo.
                </p>
                <div class="space-y-3">
                    <?php
                    $acoes = ['Auxílio a órfãos e viúvas', 'Construção de moradias', 'Justiça social', 'Defesa dos oprimidos'];
                    foreach ($acoes as $a):
                        ?>
                        <div class="program-check"><?= $a ?></div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Visão -->
            <div class="mission-card">
                <div class="section-eyebrow mb-3">Futuro</div>
                <h3>Nossa Visão</h3>
                <p class="text-[#6b6350] text-sm leading-relaxed mb-6">
                    Ser uma comunidade cristã vibrante e acolhedora, comprometida com a
                    <strong class="text-[#b45309]">transformação integral de vidas</strong> através do amor de Cristo.
                </p>
                <div class="space-y-3">
                    <?php
                    $visoes = [
                        ['fas fa-seedling', 'Crescimento Espiritual', 'Promover um ambiente onde cada membro possa aprofundar seu relacionamento com Deus'],
                        ['fas fa-hands-helping', 'Impacto Comunitário', 'Estar ativamente envolvidos na comunidade local como agentes de mudança positiva'],
                        ['fas fa-users', 'Formação de Líderes', 'Capacitar líderes que influenciem a sociedade com valores do Reino de Deus'],
                    ];
                    foreach ($visoes as [$icon, $titles, $desc]):
                        ?>
                        <div class="mission-vision-item">
                            <span class="mission-vision-icon"><i
                                    class="fas <?= substr($icon, 4) ?> text-[#d97706] text-sm"></i></span>
                            <div>
                                <h4 class="font-semibold text-[#1c1a12] text-sm mb-0.5"><?= $titles ?></h4>
                                <p class="text-[#9c9280] text-xs"><?= $desc ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Localização -->
<section class="inner-section bg-soft" id="localizacao">
    <div class="max-w-screen-xl mx-auto px-6">
        <div class="text-center mb-14">
            <div class="section-eyebrow">Visite-nos</div>
            <h2 class="section-title text-4xl md:text-5xl mb-4">Venha nos Visitar</h2>
            <div class="section-divider"></div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Info -->
            <div class="info-card">
                <div class="section-eyebrow mb-5">Informações</div>

                <div class="contact-item">
                    <span class="contact-icon-wrap"><i class="fas fa-map-marker-alt"></i></span>
                    <div>
                        <h4 class="font-semibold text-[#1c1a12] text-sm mb-1">Endereço</h4>
                        <p class="text-[#6b6350] text-sm leading-relaxed">
                            Av. Joaquim Chissano, nº 58<br>Bairro da Matola H<br>Matola, Moçambique
                        </p>
                    </div>
                </div>

                <div class="contact-item">
                    <span class="contact-icon-wrap"><i class="fas fa-clock"></i></span>
                    <div class="flex-1">
                        <h4 class="font-semibold text-[#1c1a12] text-sm mb-2">Horários de Culto</h4>
                        <div class="schedule-row"><span class="schedule-day">Domingo</span><span
                                class="schedule-time">09:00 – 14:00</span></div>
                        <div class="schedule-row"><span class="schedule-day">Quarta-feira</span><span
                                class="schedule-time">18:00 – 22:00</span></div>
                        <div class="schedule-row"><span class="schedule-day">Sexta-feira</span><span
                                class="schedule-time">18:00 – 22:00</span></div>
                    </div>
                </div>

                <div class="contact-item">
                    <span class="contact-icon-wrap"><i class="fas fa-envelope"></i></span>
                    <div>
                        <h4 class="font-semibold text-[#1c1a12] text-sm mb-1">Emails</h4>
                        <p class="text-[#6b6350] text-sm">parceiros@imgd.org.mz</p>
                        <p class="text-[#6b6350] text-sm">info@imgd.org.mz</p>
                    </div>
                </div>

                <a href="https://maps.google.com/?q=IMGD+Matola" target="_blank" rel="noopener"
                    class="mt-5 w-full flex items-center justify-center gap-2 view-all-btn-light text-sm">
                    <i class="fas fa-directions"></i>
                    Obter Direções
                </a>
            </div>

            <!-- Mapa -->
            <div class="lg:col-span-2">
                <div class="map-wrap h-full min-h-[400px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3569.706080704633!2d32.46518553243779!3d-25.924982648049895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1ee68fa9b6a8f893%3A0x82df5cea77af3550!2sIgreja%20Minist%C3%A9rio%20Da%20Gra%C3%A7a%20de%20Deus%20(IMGD)!5e0!3m2!1spt-PT!2smz!4v1755854650257!5m2!1spt-PT!2smz"
                        allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Localização da IMGD">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../Shared/Views/layout_public.php";
?>