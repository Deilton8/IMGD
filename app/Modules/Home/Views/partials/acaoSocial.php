<!-- Ação Social -->
<section class="acao-section relative h-screen overflow-hidden" aria-label="Ação Social — IMGD">

    <!-- Swiper Background -->
    <div class="absolute inset-0 z-0">
        <div class="swiper carrossel-transformacao h-full">
            <div class="swiper-wrapper">
                <?php
                $slides = [
                    ['acao-social.webp', 'Voluntários ajudando na comunidade'],
                    ['doacao-1.webp', 'Comunidade unida em oração'],
                    ['doacao-2.webp', 'Famílias sendo abençoadas'],
                    ['doacao-3.webp', 'Crianças recebendo apoio'],
                    ['doacao-4.webp', 'Projetos sociais da igreja'],
                    ['doacao-5.webp', 'Projetos sociais da igreja'],
                    ['doacao-6.webp', 'Voluntários ajudando na comunidade'],
                ];
                foreach ($slides as [$img, $alt]):
                    ?>
                    <div class="swiper-slide">
                        <img src="/assets/img/<?= $img ?>" alt="<?= $alt ?>" class="w-full h-full object-cover object-top"
                            loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Layered overlays -->
    <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#0a0805]/85 via-[#0a0805]/45 to-[#0a0805]/25"></div>
    <div class="absolute inset-0 z-10 bg-gradient-to-r from-[#0a0805]/40 to-transparent"></div>

    <!-- Content -->
    <div class="absolute inset-0 z-20 flex items-end pb-20">
        <div class="max-w-screen-xl mx-auto px-6 w-full">
            <div class="max-w-2xl">

                <!-- Eyebrow -->
                <div class="section-eyebrow mb-4" style="color:rgba(245,158,11,0.8);">
                    <span style="background:rgba(245,158,11,0.6);"></span>
                    Transformação Social
                </div>

                <!-- Headline -->
                <h2 class="acao-overlay-text font-display font-semibold text-white leading-tight mb-6"
                    style="font-family:'Cormorant Garamond',serif; font-size: clamp(2.2rem, 5vw, 4rem);">
                    Dar transforma<br>
                    <em class="text-[#fbbf24]">o nosso destino</em>
                </h2>

                <!-- CTA -->
                <a href="/acao-social" class="acao-cta-btn">
                    Saiba mais sobre Ação Social
                    <i class="fas fa-arrow-right text-sm transition-transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom gradient -->
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-[#0a0805]/60 to-transparent z-10"></div>

</section>