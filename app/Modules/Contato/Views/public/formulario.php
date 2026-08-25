<?php
ob_start();

$flashData = $_GET['flash'] ?? null;
$formData = $_GET['form_data'] ?? null;
$flashMessage = null;
$old = [];

if ($flashData) {
    $d = json_decode(base64_decode($flashData), true);
    if ($d)
        $flashMessage = $d;
}
if ($formData) {
    $d = json_decode(base64_decode($formData), true);
    if ($d)
        $old = $d;
}
?>

<!-- Page Hero -->
<section class="page-hero" role="banner">
    <div class="page-hero-content max-w-screen-xl mx-auto px-6">
        <div class="page-hero-tag">
            <i class="fas fa-envelope text-[10px]"></i>
            Fale Connosco
        </div>
        <h1 class="page-hero-title">
            Contacto
        </h1>
        <p class="page-hero-subtitle">
            Entre em contacto com a nossa comunidade de fé e amor
        </p>
    </div>
    <!-- Decorative orb -->
    <div class="absolute top-1/2 right-0 w-96 h-96 -translate-y-1/2 translate-x-1/2 rounded-full blur-3xl pointer-events-none"
         style="background: radial-gradient(circle, rgba(180,83,9,0.15), transparent 70%);"></div>
</section>

<!-- Breadcrumb -->
<nav class="breadcrumb-bar" aria-label="Navegação">
    <div class="max-w-screen-xl mx-auto px-6">
        <ol class="breadcrumb">
            <li>
                <a href="/" aria-label="Início">
                    <i class="fas fa-home text-[#f59e0b] text-xs"></i>
                    <span>Início</span>
                </a>
            </li>
            <li><i class="fas fa-chevron-right breadcrumb-sep"></i></li>
            <li><span class="breadcrumb-current">Contacto</span></li>
        </ol>
    </div>
</nav>

<!-- Content -->
<section class="inner-section" style="background:#fff;" id="contact" aria-labelledby="contacto-titulo">
    <div class="max-w-screen-xl mx-auto px-6">

        <!-- Section header -->
        <div class="text-center mb-14">
            <div class="section-eyebrow">Estamos Aqui</div>
            <h2 id="contacto-titulo" class="section-title text-4xl md:text-5xl mb-4">
                Entre em Contacto
            </h2>
            <div class="section-divider"></div>
        </div>

        <!-- Flash message -->
        <?php if ($flashMessage): ?>
            <div x-data="{ show: true }" x-show="show" x-transition class="max-w-3xl mx-auto mb-10">
                <div class="flash-card <?= $flashMessage['type'] === 'error' ? 'error' : 'success' ?>">
                    <div class="flex items-center gap-3">
                        <i class="<?= $flashMessage['type'] === 'error' ? 'fas fa-times-circle' : 'fas fa-check-circle' ?> text-lg"></i>
                        <p><?= htmlspecialchars($flashMessage['message']) ?></p>
                    </div>
                    <button @click="show = false" class="text-current opacity-50 hover:opacity-100 transition-opacity">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Formulário -->
            <div class="lg:w-1/2">
                <div class="contacto-form-card">
                    <div class="contacto-form-header">
                        <div class="section-eyebrow mb-2" style="color:rgba(255,255,255,0.5);">
                            <span style="background:rgba(255,255,255,0.35);"></span>
                            Envie uma mensagem
                        </div>
                        <h3>Formulário de Contacto</h3>
                    </div>

                    <form method="POST" action="/contato" class="p-6 space-y-5" x-data="contactForm()" x-cloak>

                        <div class="form-field-wrap">
                            <label for="nome" class="form-label"><span class="text-red-400">*</span> Nome Completo</label>
                            <input type="text" name="nome" id="nome" required
                                   x-model="formData.nome" @input="validateForm()"
                                   :class="errors.nome ? 'error' : ''"
                                   class="form-input"
                                   value="<?= htmlspecialchars($old['nome'] ?? '') ?>"
                                   placeholder="Seu nome completo">
                            <div x-show="errors.nome" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.nome"></span>
                            </div>
                        </div>

                        <div class="form-field-wrap">
                            <label for="email" class="form-label"><span class="text-red-400">*</span> Email</label>
                            <input type="email" name="email" id="email" required
                                   x-model="formData.email" @input="validateForm()"
                                   :class="errors.email ? 'error' : ''"
                                   class="form-input"
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                                   placeholder="seu@email.com">
                            <div x-show="errors.email" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.email"></span>
                            </div>
                        </div>

                        <div class="form-field-wrap">
                            <label for="assunto" class="form-label"><span class="text-red-400">*</span> Assunto</label>
                            <select name="assunto" id="assunto" required
                                    x-model="formData.assunto" @change="validateForm()"
                                    :class="errors.assunto ? 'error' : ''"
                                    class="form-select">
                                <option value="">Selecione um assunto</option>
                                <option value="Testemunho"  <?= ($old['assunto'] ?? '') === 'Testemunho' ? 'selected' : '' ?>>Testemunho</option>
                                <option value="Oração"      <?= ($old['assunto'] ?? '') === 'Oração' ? 'selected' : '' ?>>Pedido de Oração</option>
                                <option value="Informações" <?= ($old['assunto'] ?? '') === 'Informações' ? 'selected' : '' ?>>Informações</option>
                                <option value="Outro"       <?= ($old['assunto'] ?? '') === 'Outro' ? 'selected' : '' ?>>Outro</option>
                            </select>
                            <div x-show="errors.assunto" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.assunto"></span>
                            </div>
                        </div>

                        <div class="form-field-wrap">
                            <div class="flex items-center justify-between mb-1">
                                <label for="mensagem" class="form-label"><span class="text-red-400">*</span> Mensagem</label>
                                <span class="text-[11px] text-[#9c9280] font-mono" x-text="`${formData.mensagem.length}/2000`"></span>
                            </div>
                            <textarea name="mensagem" id="mensagem" rows="5" required
                                      x-model="formData.mensagem" @input="validateForm()"
                                      :class="errors.mensagem ? 'error' : ''"
                                      class="form-textarea"
                                      placeholder="Escreva a sua mensagem…"><?= htmlspecialchars($old['mensagem'] ?? '') ?></textarea>
                            <div x-show="errors.mensagem" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.mensagem"></span>
                            </div>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="button" @click="resetForm()" class="btn-reset">
                                <i class="fas fa-undo text-xs"></i> Limpar
                            </button>
                            <button type="submit" :disabled="!isFormValid" class="btn-submit">
                                Enviar Mensagem
                                <i class="fas fa-paper-plane text-sm"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Info tips -->
                <div class="info-tips mt-6">
                    <h4 class="text-sm font-semibold text-[#1c1a12] mb-3 flex items-center gap-2">
                        <i class="fas fa-info-circle text-[#d97706]"></i> Informações Importantes
                    </h4>
                    <div class="space-y-1">
                        <div class="info-tip">Respondemos em até 24 horas úteis</div>
                        <div class="info-tip">Para assuntos urgentes, utilize nosso telefone</div>
                        <div class="info-tip">Verifique sua caixa de spam caso não receba nossa resposta</div>
                    </div>
                </div>
            </div>

            <!-- Informações + Mapa -->
            <div class="lg:w-1/2">
                <div class="contacto-info-card">
                    <div class="section-eyebrow mb-5">Onde Nos Encontrar</div>
                    <h3 class="section-title text-2xl mb-6">Informações de Contacto</h3>

                    <div class="mb-6">
                        <div class="contact-item">
                            <span class="contact-icon-wrap"><i class="fas fa-map-marker-alt"></i></span>
                            <div>
                                <h4 class="font-semibold text-[#1c1a12] text-sm mb-1">Endereço</h4>
                                <p class="text-[#6b6350] text-sm leading-relaxed">
                                    Av. Joaquim Chissano, nº 58<br>
                                    Bairro da Matola H<br>
                                    Matola, Moçambique
                                </p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <span class="contact-icon-wrap"><i class="fas fa-envelope"></i></span>
                            <div>
                                <h4 class="font-semibold text-[#1c1a12] text-sm mb-1">Emails</h4>
                                <p class="text-[#6b6350] text-sm">info@imgd.org.mz</p>
                                <p class="text-[#6b6350] text-sm">parceiros@imgd.org.mz</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <span class="contact-icon-wrap"><i class="fas fa-share-alt"></i></span>
                            <div>
                                <h4 class="font-semibold text-[#1c1a12] text-sm mb-3">Redes Sociais</h4>
                                <div class="flex gap-2.5">
                                    <a href="https://web.facebook.com/www.imgdjeque.org.mz" target="_blank" rel="noopener" aria-label="Facebook" class="social-btn social-btn-fb"><i class="fab fa-facebook-f text-sm"></i></a>
                                    <a href="https://www.instagram.com/apostolojeque" target="_blank" rel="noopener" aria-label="Instagram" class="social-btn social-btn-ig"><i class="fab fa-instagram text-sm"></i></a>
                                    <a href="https://youtube.com/@imgdvideos" target="_blank" rel="noopener" aria-label="YouTube" class="social-btn social-btn-yt"><i class="fab fa-youtube text-sm"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mapa inline -->
                    <div class="map-wrap" style="height:280px;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3569.706080704633!2d32.46518553243779!3d-25.924982648049895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1ee68fa9b6a8f893%3A0x82df5cea77af3550!2sIgreja%20Minist%C3%A9rio%20Da%20Gra%C3%A7a%20de%20Deus%20(IMGD)!5e0!3m2!1spt-PT!2smz!4v1755854650257!5m2!1spt-PT!2smz"
                            allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            title="Localização da Igreja Ministério da Graça de Deus">
                        </iframe>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../../Shared/Views/layout_public.php";
?>