<?php ob_start(); ?>

<!-- Page Hero with image -->
<section class="page-hero" role="banner">
    <img src="/assets/img/declaracao-de-fe.webp" alt="Declaração de Fé" class="page-hero-bg" loading="eager">
    <div class="page-hero-content max-w-screen-xl mx-auto px-6">
        <div class="page-hero-tag"><i class="fas fa-cross text-[10px]"></i> Fundamentos da Fé</div>
        <h1 class="page-hero-title">Declaração<br><em>de Fé</em></h1>
        <p class="page-hero-subtitle">
            Os pilares que fundamentam nossa fé e guiam nossa comunidade cristã.
        </p>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-[#f8f6f2] to-transparent z-10"></div>
</section>

<!-- Breadcrumb -->
<nav class="breadcrumb-bar" aria-label="Navegação estrutural">
    <div class="max-w-screen-xl mx-auto px-6">
        <ol class="breadcrumb">
            <li><a href="/"><i class="fas fa-home text-[#f59e0b] text-xs"></i><span>Início</span></a></li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><span class="breadcrumb-current" aria-current="page">Declaração de Fé</span></li>
        </ol>
    </div>
</nav>

<!-- Content -->
<main class="inner-section bg-soft">
    <div class="max-w-screen-xl mx-auto px-6">

        <!-- Section header -->
        <div class="text-center mb-14">
            <div class="section-eyebrow">O Que Cremos</div>
            <h2 class="section-title text-4xl md:text-5xl mb-4">Crenças Fundamentais</h2>
            <div class="section-divider"></div>
        </div>

        <?php
        $credos = [
            [
                'fas fa-book',
                'A Bíblia Sagrada',
                'Acreditamos que a Bíblia é a Palavra inspirada de Deus, servindo como guia infalível para a fé e a conduta cristã.',
                '"Toda a Escritura é inspirada por Deus e útil para o ensino, para a repreensão, para a correção e para a instrução na justiça."',
                '2 Timóteo 3:16'
            ],
            [
                'fas fa-cross',
                'Deus Triúno',
                'Professamos a fé em um único Deus, eternamente existente em três pessoas: Pai, Filho e Espírito Santo.',
                '"Portanto, ide, fazei discípulos de todas as nações, batizando-os em nome do Pai, e do Filho, e do Espírito Santo."',
                'Mateus 28:19'
            ],
            [
                'fas fa-dove',
                'Jesus Cristo',
                'Reconhecemos Jesus Cristo como o Filho de Deus, concebido pelo Espírito Santo, nascido da virgem Maria, verdadeiro Deus e verdadeiro homem.',
                '"Descerá sobre ti o Espírito Santo, e a virtude do Altíssimo te cobrirá com a sua sombra; pelo que também o Santo... será chamado Filho de Deus."',
                'Lucas 1:35'
            ],
            [
                'fas fa-praying-hands',
                'Salvação pela Graça',
                'Cremos que a salvação é um dom gratuito de Deus, recebido pela fé em Jesus Cristo, não resultante de obras humanas.',
                '"Porque pela graça sois salvos, por meio da fé; e isso não vem de vós, é dom de Deus."',
                'Efésios 2:8'
            ],
            [
                'fas fa-cross',
                'Obra Redentora de Cristo',
                'Afirmamos que Jesus morreu na cruz pelos pecados da humanidade, foi sepultado e ressuscitou ao terceiro dia, proporcionando justificação para todos os que creem.',
                '"Primeiramente vos entreguei o que também recebi: que Cristo morreu por nossos pecados, segundo as Escrituras."',
                '1 Coríntios 15:3'
            ],
            [
                'fas fa-water',
                'Batismo nas Águas',
                'Praticamos o batismo por imersão em nome do Pai, do Filho e do Espírito Santo, como testemunho público da fé no Senhor Jesus Cristo.',
                '"Portanto, ide, fazei discípulos de todas as nações, batizando-os em nome do Pai, e do Filho, e do Espírito Santo."',
                'Mateus 28:19'
            ],
            [
                'fas fa-fire',
                'Batismo no Espírito Santo',
                'Cremos que o batismo no Espírito Santo é uma experiência distinta da conversão, evidenciada pelo falar em línguas, conforme o Espírito concede.',
                '"E todos foram cheios do Espírito Santo, e começaram a falar noutras línguas, conforme o Espírito Santo lhes concedia que falassem."',
                'Atos 2:4'
            ],
            [
                'fas fa-gifts',
                'Dons Espirituais',
                'Acreditamos na atualidade dos dons do Espírito Santo, concedidos à Igreja para edificação, exortação e consolação dos crentes.',
                '"Ora, há diversidade de dons, mas o Espírito é o mesmo."',
                '1 Coríntios 12:4'
            ],
            [
                'fas fa-hands',
                'Santificação',
                'Enfatizamos a necessidade de uma vida santa, separada do pecado, como fruto da obra regeneradora do Espírito Santo no crente.',
                '"Mas, como é santo aquele que vos chamou, sede vós também santos em toda a vossa maneira de viver."',
                '1 Pedro 1:15'
            ],
            [
                'fas fa-hand-holding-medical',
                'Cura Divina',
                'Cremos que a cura física é provida na expiação de Cristo e é privilégio de todos os crentes.',
                '"Verdadeiramente, ele tomou sobre si as nossas enfermidades e as nossas dores levou sobre si."',
                'Isaías 53:4'
            ],
            [
                'fas fa-cloud',
                'Segunda Vinda de Cristo',
                'Aguardamos a iminente volta de Jesus Cristo para buscar a Sua Igreja e estabelecer o Seu Reino eterno.',
                '"Porque o mesmo Senhor descerá do céu com alarido, e com voz de arcanjo, e com a trombeta de Deus."',
                '1 Tessalonicenses 4:16'
            ],
            [
                'fas fa-balance-scale',
                'Juízo Final',
                'Cremos que haverá um juízo final, onde os ímpios serão ressuscitados para o julgamento eterno segundo as suas obras.',
                null,
                null
            ],
        ];
        ?>

        <!-- Articles -->
        <div class="space-y-5 max-w-4xl mx-auto">
            <?php foreach ($credos as $i => [$icon, $titles, $text, $quote, $ref]): ?>
                <article class="fe-article scroll-reveal-item" data-delay="<?= $i * 60 ?>">
                    <!-- Decorative number -->
                    <div class="fe-number"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>

                    <div class="flex items-start gap-5 relative z-10">
                        <span class="fe-icon-wrap"><i class="<?= $icon ?>"></i></span>
                        <div class="flex-1 min-w-0">
                            <h3 class="section-title text-xl md:text-2xl mb-2"><?= $titles ?></h3>
                            <p class="text-[#6b6350] text-sm leading-relaxed mb-3"><?= $text ?></p>
                            <?php if ($quote): ?>
                                <div class="fe-blockquote">
                                    <blockquote><?= $quote ?></blockquote>
                                    <footer>— <?= $ref ?></footer>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    </div>
</main>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../Shared/Views/layout_public.php";
?>