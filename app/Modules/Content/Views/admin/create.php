<?php ob_start(); ?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50/20 py-8 px-4 sm:px-6 lg:px-8"
    x-data="contentForm()" x-cloak>
    <div class="max-w-5xl mx-auto">

        <!-- Header -->
        <div class="mb-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Criar Novo Conteúdo</h1>
                        <p class="text-gray-600 mt-1">Preencha as informações abaixo</p>
                    </div>
                </div>
                <a href="/admin/conteudos"
                    class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-gray-300 rounded-xl hover:border-gray-400 hover:shadow-lg transition-all font-medium text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Voltar
                </a>
            </div>
        </div>

        <!-- Formulário -->
        <form method="POST" class="space-y-8">

            <!-- Seção 1: Tipo + Campos comuns -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">1</span>
                        Informações Gerais
                    </h2>
                </div>
                <div class="p-6 space-y-6">

                    <!-- Tipo -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Tipo de Conteúdo
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="tipo" value="sermao" x-model="tipo" class="sr-only">
                                <div :class="tipo === 'sermao' ? 'border-purple-500 bg-purple-50 ring-2 ring-purple-300' : 'border-gray-300 hover:border-purple-300'"
                                    class="flex flex-col items-center gap-2 p-4 border-2 rounded-xl transition-all">
                                    <span class="text-3xl">📖</span>
                                    <span class="font-semibold text-gray-800">Sermão</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="tipo" value="publicacao" x-model="tipo" class="sr-only">
                                <div :class="tipo === 'publicacao' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-300' : 'border-gray-300 hover:border-blue-300'"
                                    class="flex flex-col items-center gap-2 p-4 border-2 rounded-xl transition-all">
                                    <span class="text-3xl">📰</span>
                                    <span class="font-semibold text-gray-800">Publicação</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="tipo" value="evento" x-model="tipo" class="sr-only">
                                <div :class="tipo === 'evento' ? 'border-green-500 bg-green-50 ring-2 ring-green-300' : 'border-gray-300 hover:border-green-300'"
                                    class="flex flex-col items-center gap-2 p-4 border-2 rounded-xl transition-all">
                                    <span class="text-3xl">📅</span>
                                    <span class="font-semibold text-gray-800">Evento</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Título -->
                    <div>
                        <label for="titulo" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="text-red-500">*</span> Título
                        </label>
                        <input type="text" name="titulo" id="titulo" required x-model="titulo" maxlength="255"
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all bg-gray-50 hover:bg-white focus:bg-white"
                            :placeholder="tipo === 'sermao' ? 'Ex: A Esperança em Cristo' : tipo === 'publicacao' ? 'Ex: Novo Testemunho da Semana' : 'Ex: Culto de Aniversário da Igreja'">
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <div class="relative">
                            <select name="status" id="status" x-model="status"
                                class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white appearance-none cursor-pointer transition-all">
                                <option value="rascunho">📝 Rascunho</option>
                                <option value="publicado">🌐 Publicado</option>
                                <option value="arquivado">📁 Arquivado</option>
                                <template x-if="tipo === 'evento'">
                                    <option value="pendente">⏳ Pendente</option>
                                </template>
                                <template x-if="tipo === 'evento'">
                                    <option value="em_andamento">▶️ Em andamento</option>
                                </template>
                                <template x-if="tipo === 'evento'">
                                    <option value="concluido">✅ Concluído</option>
                                </template>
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
                <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">2</span>
                        <span x-text="tipo === 'sermao' ? 'Detalhes do Sermão' : tipo === 'publicacao' ? 'Detalhes da Publicação' : 'Detalhes do Evento'">Detalhes</span>
                    </h2>
                </div>
                <div class="p-6 space-y-6">

                    <!-- Sermão: Pregador + Data -->
                    <template x-if="tipo === 'sermao'">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label for="pregador" class="block text-sm font-semibold text-gray-700 mb-2">Pregador</label>
                                <input type="text" name="pregador" id="pregador" list="pregadores-list"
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
                                    class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                            </div>
                        </div>
                    </template>

                    <!-- Publicação: Categoria + Publicado Em -->
                    <template x-if="tipo === 'publicacao'">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label for="categoria" class="block text-sm font-semibold text-gray-700 mb-2">Categoria</label>
                                <div class="relative">
                                    <select name="categoria" id="categoria"
                                        class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white appearance-none cursor-pointer transition-all">
                                        <option value="blog">📝 Blog</option>
                                        <option value="testemunho">🙏 Testemunho</option>
                                        <option value="aviso">📢 Aviso</option>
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
                                    class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                            </div>
                        </div>
                    </template>

                    <!-- Evento: Local + Data início + Data fim -->
                    <template x-if="tipo === 'evento'">
                        <div class="space-y-6">
                            <div>
                                <label for="local" class="block text-sm font-semibold text-gray-700 mb-2">Local do Evento</label>
                                <input type="text" name="local" id="local"
                                    class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all"
                                    placeholder="Ex: Templo Central, Sala 3...">
                            </div>
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div>
                                    <label for="data_inicio" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <span class="text-red-500">*</span> Data de Início
                                    </label>
                                    <input type="datetime-local" name="data_inicio" id="data_inicio"
                                        class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                                </div>
                                <div>
                                    <label for="data_fim" class="block text-sm font-semibold text-gray-700 mb-2">Data de Término</label>
                                    <input type="datetime-local" name="data_fim" id="data_fim"
                                        class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all cursor-pointer">
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Campo vazio quando nenhum tipo selecionado -->
                    <template x-if="!tipo">
                        <p class="text-gray-400 text-center py-4">Selecione um tipo de conteúdo acima para ver os campos específicos.</p>
                    </template>
                </div>
            </div>

            <!-- Seção 3: Conteúdo/Descrição -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">3</span>
                        <span x-text="tipo === 'evento' ? 'Descrição' : 'Conteúdo'">Conteúdo</span>
                    </h2>
                </div>
                <div class="p-6">
                    <textarea name="conteudo" id="conteudo" rows="10"
                        class="w-full px-4 py-3.5 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all resize-y"
                        :placeholder="tipo === 'evento' ? 'Descreva o evento...' : tipo === 'publicacao' ? 'Escreva o texto da publicação...' : 'Escreva o conteúdo do sermão...'"></textarea>
                </div>
            </div>

            <!-- Seção 4: Mídias -->
            <?php if (!empty($midias)): ?>
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-700 px-6 py-4">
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
            <div class="flex items-center justify-end gap-4 pb-8">
                <a href="/admin/conteudos"
                    class="px-6 py-3.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-all">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-8 py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                    ✅ Criar Conteúdo
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function contentForm() {
        return {
            tipo: '',
            titulo: '',
            status: 'rascunho',
        }
    }
</script>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../../Shared/Views/layout.php";
?>
