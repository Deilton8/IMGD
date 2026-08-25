<!-- ================> Header <================== -->
<header class="header fixed top-0 left-0 right-0 z-50" x-data="{
    mobileMenuOpen: false,
    mobileSobreOpen: false
}">

    <!-- Main Navigation -->
    <nav id="main-nav" class="bg-transparent transition-all duration-500 z-50" role="navigation"
        aria-label="Navegação principal">
        <div class="max-w-screen-xl mx-auto px-6">
            <div class="flex justify-between items-center">

                <!-- Logo -->
                <a href="/" class="flex items-center header-logo" aria-label="Página inicial — IMGD">
                    <img src="/assets/img/logo.webp" alt="IMGD"
                        class="w-auto h-28 md:h-32 object-contain transition-all duration-300 logo-image">
                </a>

                <!-- Menu Trigger -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen"
                    aria-controls="sidebar-menu" aria-label="Alternar menu" class="relative flex flex-col gap-[5px] items-end justify-center w-12 h-12 p-3 rounded-xl
                           bg-black/20 border border-white/50 backdrop-blur-sm
                           hover:border-yellow-500/70 hover:bg-yellow-500/30
                           transition-all duration-300 group">
                    <span class="block h-[1.5px] bg-yellow-500 rounded-full transition-all duration-300 w-5"
                        :class="mobileMenuOpen ? 'rotate-45 translate-y-[6.5px] w-5' : ''"></span>
                    <span class="block h-[1.5px] bg-yellow-500 rounded-full transition-all duration-300 w-3.5"
                        :class="mobileMenuOpen ? 'opacity-0 w-0' : ''"></span>
                    <span class="block h-[1.5px] bg-yellow-500 rounded-full transition-all duration-300 w-5"
                        :class="mobileMenuOpen ? '-rotate-45 -translate-y-[6.5px] w-5' : ''"></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div x-cloak x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-350"
        x-transition:enter-start="opacity-0 translate-x-full" x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-250" x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 translate-x-full" id="sidebar-menu"
        class="fixed top-0 right-0 h-full w-[320px] z-40 overflow-y-auto flex flex-col" style="background: #0a0805;"
        role="dialog" aria-modal="true" aria-label="Menu lateral" @click.away="mobileMenuOpen = false">
        <!-- Sidebar Top -->
        <div class="flex items-center justify-between px-6 py-5 border-b border-white/[0.06]">
            <div class="flex items-center gap-3">
                <img src="/assets/img/logo.webp" alt="IMGD" class="h-10 w-auto object-contain opacity-80">
            </div>
            <button @click="mobileMenuOpen = false"
                class="w-9 h-9 flex items-center justify-center rounded-lg border border-white/10 text-white/50 hover:text-white hover:border-white/20 transition-all"
                aria-label="Fechar menu">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 px-4 py-6">
            <ul class="space-y-1">

                <!-- Início -->
                <li>
                    <a href="/"
                        class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-white/60 hover:text-white hover:bg-white/[0.06] transition-all duration-200 group"
                        role="menuitem">
                        <span class="menu-item-icon"><i class="fas fa-home text-[#f59e0b] text-sm"></i></span>
                        <span class="font-medium text-sm tracking-wide">Início</span>
                    </a>
                </li>

                <!-- Sobre (dropdown) -->
                <li>
                    <button @click="mobileSobreOpen = !mobileSobreOpen" :aria-expanded="mobileSobreOpen"
                        class="w-full flex items-center justify-between gap-3.5 px-4 py-3 rounded-xl text-white/60 hover:text-white hover:bg-white/[0.06] transition-all duration-200 group">
                        <div class="flex items-center gap-3.5">
                            <span class="menu-item-icon"><i
                                    class="fas fa-info-circle text-[#f59e0b] text-sm"></i></span>
                            <span class="font-medium text-sm tracking-wide">Sobre</span>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-white/30 transition-transform duration-200"
                            :class="mobileSobreOpen ? 'rotate-90' : ''"></i>
                    </button>

                    <ul x-show="mobileSobreOpen" x-transition class="mt-1 ml-[52px] space-y-0.5" role="menu">
                        <?php
                        $submenuItems = [
                            ['/declaracao-de-fe', 'fa-cross', 'Declaração de Fé'],
                            ['/sobre-imgd', 'fa-church', 'IMGD'],
                            ['/apostolo-jeque', 'fa-user-circle', 'Ap. Jeque'],
                            ['/acao-social', 'fa-hands-helping', 'Acção Social'],
                        ];
                        foreach ($submenuItems as [$url, $icon, $label]):
                            ?>
                            <li>
                                <a href="<?= $url ?>"
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-white/45 hover:text-[#fbbf24] hover:bg-white/[0.04] transition-all text-sm"
                                    role="menuitem">
                                    <i class="fas <?= $icon ?> text-[#f59e0b]/50 text-xs w-4 text-center"></i>
                                    <?= $label ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>

                <!-- Conteúdos -->
                <li>
                    <a href="/conteudos"
                        class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-white/60 hover:text-white hover:bg-white/[0.06] transition-all duration-200 group"
                        role="menuitem">
                        <span class="menu-item-icon"><i class="fas fa-layer-group text-[#f59e0b] text-sm"></i></span>
                        <span class="font-medium text-sm tracking-wide">Conteúdos</span>
                    </a>
                </li>

                <!-- Contato -->
                <li>
                    <a href="/contato"
                        class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-white/60 hover:text-white hover:bg-white/[0.06] transition-all duration-200 group"
                        role="menuitem">
                        <span class="menu-item-icon"><i class="fas fa-envelope text-[#f59e0b] text-sm"></i></span>
                        <span class="font-medium text-sm tracking-wide">Contato</span>
                    </a>
                </li>

            </ul>
    </div>

    <!-- Backdrop -->
    <div x-cloak x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-30"
        @click="mobileMenuOpen = false"></div>

</header>
<!-- ================> Header end <================== -->