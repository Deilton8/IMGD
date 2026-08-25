<!-- Contacto -->
<section class="contacto-section" id="contact" aria-labelledby="contacto-titulo">
    <div class="max-w-screen-xl mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-14">
            <div class="section-eyebrow">Fale Connosco</div>
            <h2 id="contacto-titulo" class="section-title text-4xl md:text-5xl mb-4">
                Entre em Contacto
            </h2>
            <div class="section-divider"></div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Formulário -->
            <div class="lg:w-1/2">
                <div class="contacto-form-card">
                    <div class="contacto-form-header">
                        <div class="section-eyebrow mb-2" style="color:rgba(255,255,255,0.6);">
                            <span style="background:rgba(255,255,255,0.4);"></span>
                            Envie uma mensagem
                        </div>
                        <h3>Formulário de Contacto</h3>
                    </div>

                    <form method="POST" action="/contato" class="p-6 space-y-5" x-data="contactForm()" x-cloak>

                        <!-- Nome -->
                        <div class="form-field-wrap">
                            <label for="nome" class="form-label">
                                <span class="text-red-400">*</span> Nome Completo
                            </label>
                            <input type="text" name="nome" id="nome" required x-model="formData.nome"
                                @input="validateForm()" :class="errors.nome ? 'error' : ''" class="form-input"
                                value="<?= htmlspecialchars($old['nome'] ?? '') ?>" placeholder="Seu nome completo">
                            <div x-show="errors.nome" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.nome"></span>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="form-field-wrap">
                            <label for="email" class="form-label">
                                <span class="text-red-400">*</span> Email
                            </label>
                            <input type="email" name="email" id="email" required x-model="formData.email"
                                @input="validateForm()" :class="errors.email ? 'error' : ''" class="form-input"
                                value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="seu@email.com">
                            <div x-show="errors.email" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.email"></span>
                            </div>
                        </div>

                        <!-- Assunto -->
                        <div class="form-field-wrap">
                            <label for="assunto" class="form-label">
                                <span class="text-red-400">*</span> Assunto
                            </label>
                            <select name="assunto" id="assunto" required x-model="formData.assunto"
                                @change="validateForm()" :class="errors.assunto ? 'error' : ''" class="form-select">
                                <option value="">Selecione um assunto</option>
                                <option value="Testemunho" <?= ($old['assunto'] ?? '') === 'Testemunho' ? 'selected' : '' ?>>
                                    Testemunho</option>
                                <option value="Oração" <?= ($old['assunto'] ?? '') === 'Oração' ? 'selected' : '' ?>>Pedido
                                    de Oração</option>
                                <option value="Informações" <?= ($old['assunto'] ?? '') === 'Informações' ? 'selected' : '' ?>>Informações</option>
                                <option value="Outro" <?= ($old['assunto'] ?? '') === 'Outro' ? 'selected' : '' ?>>Outro
                                </option>
                            </select>
                            <div x-show="errors.assunto" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.assunto"></span>
                            </div>
                        </div>

                        <!-- Mensagem -->
                        <div class="form-field-wrap">
                            <div class="flex items-center justify-between mb-1">
                                <label for="mensagem" class="form-label">
                                    <span class="text-red-400">*</span> Mensagem
                                </label>
                                <span class="text-[11px] text-[#9c9280] font-mono"
                                    x-text="`${formData.mensagem.length}/2000`"></span>
                            </div>
                            <textarea name="mensagem" id="mensagem" rows="5" required x-model="formData.mensagem"
                                @input="validateForm()" :class="errors.mensagem ? 'error' : ''" class="form-textarea"
                                placeholder="Escreva a sua mensagem…"><?= htmlspecialchars($old['mensagem'] ?? '') ?></textarea>
                            <div x-show="errors.mensagem" x-transition class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <span x-text="errors.mensagem"></span>
                            </div>
                        </div>

                        <!-- Buttons -->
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
            </div>

            <!-- Informações de contacto -->
            <div class="lg:w-1/2">
                <div class="contacto-info-card">

                    <div class="section-eyebrow mb-6">Onde Nos Encontrar</div>
                    <h3 class="section-title text-2xl mb-6">Informações de Contacto</h3>

                    <div>
                        <!-- Morada -->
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

                        <!-- Email -->
                        <div class="contact-item">
                            <span class="contact-icon-wrap"><i class="fas fa-envelope"></i></span>
                            <div>
                                <h4 class="font-semibold text-[#1c1a12] text-sm mb-1">Emails</h4>
                                <p class="text-[#6b6350] text-sm">info@imgd.org.mz</p>
                                <p class="text-[#6b6350] text-sm">parceiros@imgd.org.mz</p>
                            </div>
                        </div>

                        <!-- Redes Sociais -->
                        <div class="contact-item">
                            <span class="contact-icon-wrap"><i class="fas fa-share-alt"></i></span>
                            <div>
                                <h4 class="font-semibold text-[#1c1a12] text-sm mb-3">Redes Sociais</h4>
                                <div class="flex gap-2.5">
                                    <a href="https://web.facebook.com/www.imgdjeque.org.mz" target="_blank"
                                        rel="noopener" aria-label="Facebook" class="social-btn social-btn-fb">
                                        <i class="fab fa-facebook-f text-sm"></i>
                                    </a>
                                    <a href="https://www.instagram.com/apostolojeque" target="_blank" rel="noopener"
                                        aria-label="Instagram" class="social-btn social-btn-ig">
                                        <i class="fab fa-instagram text-sm"></i>
                                    </a>
                                    <a href="https://youtube.com/@imgdvideos" target="_blank" rel="noopener"
                                        aria-label="YouTube" class="social-btn social-btn-yt">
                                        <i class="fab fa-youtube text-sm"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>