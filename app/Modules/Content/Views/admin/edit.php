<?php ob_start(); ?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50/20 py-8 px-4 sm:px-6 lg:px-8"
    x-data="contentEditForm()" x-cloak>
    <div class="max-w-5xl mx-auto">

        <!-- Header -->
        <div class="mb-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Editar Conteúdo</h1>
                        <p class="text-gray-600 mt-1"><?= htmlspecialchars($conteudo['titulo']) ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/admin/conteudo/<?= $conteudo['id'] ?>"
                        class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-gray-300 rounded-xl hover:border-gray-400 hover:shadow-lg transition-all font-medium text-gray-700">
                        👁️ Ver
                    </a>
                    <a href="/admin/conteudos"
                        class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-gray-300 rounded-xl hover:border-gray-400 hover:shadow-lg transition-all font-medium text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Voltar
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulário -->
        <form method="POST" class="space-y-8">

            <!-- Seção 1: Tipo + Campos comuns -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">1</span>
                        Informações Gerais
                    </h2>
                </div>
                <div class="p-6 space-y-6">

                    <!-- Tipo (readonly exibição + campo hidden) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Conteúdo</label>
                        <input type="hidden" name="tipo" value="<?= htmlspecialchars($conteudo['tipo']) ?>">
                        <div class="inline-flex items-center gap-2 px-4 py-3 rounded-xl border-2 font-semibold
                            <?= match($conteudo['tipo']) {
                                'sermao'     => 'border-purple-300 bg-purple-50 text-purple-800',
                                'publicacao' => 'border-blue-300 bg-blue-50 text-blue-800',
                                'evento'     => 'border-green-300 bg-green-50 text-green-800',
                                default      => 'border-gray-300 bg-gray-50 text-gray-800',
                            } ?>">
                            <?= match($conteudo['tipo']) { 'sermao' => '📖 Sermão', 'publicacao' => '📰 Publicação', 'evento' => '📅 Evento', default => $conteudo['tipo'] } ?>
                            <span class="text-xs font-normal opacity-70">(não editável)</span>
                        </div>
                    </div>

                    <!-- Título -->
                    <div>
                        <label for="titulo" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Título
                        </label>
                        <input type="text" name="titulo" id="titulo" required maxlength="255"
                            value="<?= htmlspecialchars($conteudo['titulo']) ?>"
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all bg-gray-50 hover:bg-white focus:bg-white">
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <div class="relative">
                            <select name="status" id="status"
                                class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white appearance-none cursor-pointer transition-all">
                                <option value="rascunho"     <?= $conteudo['status'] === 'rascunho'     ? 'selected' : '' ?>>📝 Rascunho</option>
                                <option value="publicado"    <?= $conteudo['status'] === 'publicado'    ? 'selected' : '' ?>>🌐 Publicado</option>
                                <option value="arquivado"    <?= $conteudo['status'] === 'arquivado'    ? 'selected' : '' ?>>📁 Arquivado</option>
                                <?php if ($conteudo['tipo'] === 'evento'): ?>
                                <option value="pendente"     <?= $conteudo['status'] === 'pendente'     ? 'selected' : '' ?>>⏳ Pendente</option>
                                <option value="em_andamento" <?= $conteudo['status'] === 'em_andamento' ? 'selected' : '' ?>>▶️ Em andamento</option>
                                <option value="concluido"    <?= $conteudo['status'] === 'concluido'    ? 'selected' : '' ?>>✅ Concluído</option>
                                <?php endif; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 2: Campos específicos por tipo -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">2</span>
                        <?= match($conteudo['tipo']) { 'sermao' => 'Detalhes do Sermão', 'publicacao' => 'Detalhes da Publicação', 'evento' => 'Detalhes do Evento', default => 'Detalhes' } ?>
                    </h2>
                </div>
                <div class="p-6 space-y-6">

                    <?php if ($conteudo['tipo'] === 'sermao'): ?>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="pregador" class="block text-sm font-semibold text-gray-700 mb-2">Pregador</label>
                            <input type="text" name="pregador" id="pregador" list="pregadores-list"
                                value="<?= htmlspecialchars($conteudo['pregador'] ?? '') ?>"
                                class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all"
                                placeholder="Nome do pregador">
                            <datalist id="pregadores-list">
                                <?php foreach ($pregadores as $p): ?>
                                    <option value="<?= htmlspecialchars($p) ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <div>
                            <label for="data" class="block text-sm font-semibold text-gray-700 mb-2">Data do Sermão</label>
                            <input type="date" name="data" id="data"
                                value="<?= htmlspecialchars($conteudo['data'] ?? '') ?>"
                                class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                        </div>
                    </div>

                    <?php elseif ($conteudo['tipo'] === 'publicacao'): ?>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">Categoria</label>
                            <div class="relative">
                                <select name="categoria" id="categoria"
                                    class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white appearance-none cursor-pointer transition-all">
                                    <option value="blog"       <?= ($conteudo['categoria'] ?? '') === 'blog'       ? 'selected' : '' ?>>📝 Blog</option>
                                    <option value="testemunho" <?= ($conteudo['categoria'] ?? '') === 'testemunho' ? 'selected' : '' ?>>🙏 Testemunho</option>
                                    <option value="aviso"      <?= ($conteudo['categoria'] ?? '') === 'aviso'      ? 'selected' : '' ?>>📢 Aviso</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="publicado_em" class="block text-sm font-semibold text-gray-700 mb-2">Data de Publicação</label>
                            <input type="datetime-local" name="publicado_em" id="publicado_em"
                                value="<?= !empty($conteudo['publicado_em']) ? date('Y-m-d\TH:i', strtotime($conteudo['publicado_em'])) : '' ?>"
                                class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                        </div>
                    </div>

                    <?php elseif ($conteudo['tipo'] === 'evento'): ?>
                    <div class="space-y-6">
                        <div>
                            <label for="local" class="block text-sm font-semibold text-gray-700 mb-2">Local do Evento</label>
                            <input type="text" name="local" id="local"
                                value="<?= htmlspecialchars($conteudo['local'] ?? '') ?>"
                                class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all"
                                placeholder="Ex: Templo Central, Sala 3...">
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label for="data_inicio" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span class="text-red-500">*</span> Data de Início
                                </label>
                                <input type="datetime-local" name="data_inicio" id="data_inicio"
                                    value="<?= !empty($conteudo['data_inicio']) ? date('Y-m-d\TH:i', strtotime($conteudo['data_inicio'])) : '' ?>"
                                    class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                            </div>
                            <div>
                                <label for="data_fim" class="block text-sm font-semibold text-gray-700 mb-2">Data de Término</label>
                                <input type="datetime-local" name="data_fim" id="data_fim"
                                    value="<?= !empty($conteudo['data_fim']) ? date('Y-m-d\TH:i', strtotime($conteudo['data_fim'])) : '' ?>"
                                    class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Seção 3: Conteúdo -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">3</span>
                        <?= $conteudo['tipo'] === 'evento' ? 'Descrição' : 'Conteúdo' ?>
                    </h2>
                </div>
                <div class="p-6">
                    <textarea name="conteudo" id="conteudo" rows="10"
                        class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all resize-y"><?= htmlspecialchars($conteudo['conteudo'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Seção 4: Mídias -->
            <?php if (!empty($midias)): ?>
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">4</span>
                        Mídias
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        <?php foreach ($midias as $midia): ?>
                            <label class="cursor-pointer group">
                                <input type="checkbox" name="midias[]" value="<?= $midia['id'] ?>"
                                    <?= in_array($midia['id'], $midiasConteudo ?? []) ? 'checked' : '' ?>
                                    class="sr-only peer">
                                <div class="border-2 border-gray-200 rounded-xl p-3 hover:border-indigo-400 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition-all text-center">
                                    <div class="text-2xl mb-1">
                                        <?php
                                        $tipo_arquivo = $midia['tipo_arquivo'] ?? '';
                                        echo match(true) {
                                            str_contains($tipo_arquivo, 'audio') => '🎵',
                                            str_contains($tipo_arquivo, 'video') => '🎬',
                                            str_contains($tipo_arquivo, 'pdf')   => '📄',
                                            str_contains($tipo_arquivo, 'image') => '🖼️',
                                            default => '📎',
                                        };
                                        ?>
                                    </div>
                                    <p class="text-xs font-medium text-gray-700 truncate" title="<?= htmlspecialchars($midia['nome_arquivo'] ?? '') ?>">
                                        <?= htmlspecialchars($midia['nome_arquivo'] ?? 'Sem nome') ?>
                                    </p>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Ações -->
            <div class="flex items-center justify-between pb-8">
                <a href="/admin/conteudo/<?= $conteudo['id'] ?>/deletar"
                    onclick="return confirm('Tem certeza que deseja excluir este conteúdo?')"
                    class="px-6 py-3.5 bg-red-50 border border-red-300 text-red-700 rounded-xl hover:bg-red-100 font-medium transition-all">
                    🗑️ Excluir
                </a>
                <div class="flex items-center gap-4">
                    <a href="/admin/conteudos"
                        class="px-6 py-3.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-all">
                        Cancelar
                    </a>
                    <button type="submit"
                        class="px-8 py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                        💾 Salvar Alterações
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function contentEditForm() {
        return {}
    }
</script>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../../Shared/Views/layout.php";
?>
