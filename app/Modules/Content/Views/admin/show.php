<?php ob_start(); ?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50/20 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg text-3xl
                    <?= match($conteudo['tipo']) {
                        'sermao'     => 'bg-purple-100',
                        'publicacao' => 'bg-blue-100',
                        'evento'     => 'bg-green-100',
                        default      => 'bg-gray-100',
                    } ?>">
                    <?= match($conteudo['tipo']) { 'sermao' => '📖', 'publicacao' => '📰', 'evento' => '📅', default => '📄' } ?>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($conteudo['titulo']) ?></h1>
                    <p class="text-gray-500 text-sm mt-0.5">/<?= htmlspecialchars($conteudo['slug']) ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="/admin/conteudo/<?= $conteudo['id'] ?>/editar"
                    class="inline-flex items-center gap-2 px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-medium transition-all shadow-md hover:shadow-lg">
                    ✏️ Editar
                </a>
                <a href="/admin/conteudos"
                    class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-gray-300 rounded-xl hover:border-gray-400 font-medium text-gray-700 transition-all">
                    ← Voltar
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Coluna principal: conteúdo -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Conteúdo/Descrição -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-gray-700 to-gray-900 px-6 py-4">
                        <h2 class="text-lg font-bold text-white">
                            <?= $conteudo['tipo'] === 'evento' ? 'Descrição' : 'Conteúdo' ?>
                        </h2>
                    </div>
                    <div class="p-6">
                        <?php if (!empty($conteudo['conteudo'])): ?>
                            <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed whitespace-pre-wrap"><?= htmlspecialchars($conteudo['conteudo']) ?></div>
                        <?php else: ?>
                            <p class="text-gray-400 italic">Nenhum conteúdo cadastrado.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Mídias -->
                <?php if (!empty($conteudo['midias'])): ?>
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-gray-700 to-gray-900 px-6 py-4">
                        <h2 class="text-lg font-bold text-white">Mídias (<?= count($conteudo['midias']) ?>)</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            <?php foreach ($conteudo['midias'] as $midia): ?>
                                <a href="/<?= htmlspecialchars($midia['caminho_arquivo'] ?? '#') ?>" target="_blank"
                                    class="flex flex-col items-center gap-2 p-4 border border-gray-200 rounded-xl hover:border-indigo-400 hover:bg-indigo-50 transition-all text-center group">
                                    <span class="text-3xl">
                                        <?php
                                        $t = $midia['tipo_arquivo'] ?? '';
                                        echo match(true) {
                                            str_contains($t, 'audio') => '🎵',
                                            str_contains($t, 'video') => '🎬',
                                            str_contains($t, 'pdf')   => '📄',
                                            str_contains($t, 'image') => '🖼️',
                                            default => '📎',
                                        };
                                        ?>
                                    </span>
                                    <span class="text-xs font-medium text-gray-700 group-hover:text-indigo-700 truncate w-full">
                                        <?= htmlspecialchars($midia['nome_arquivo'] ?? 'Arquivo') ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Coluna lateral: metadados -->
            <div class="space-y-6">

                <!-- Status e Tipo -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 space-y-4">
                    <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-2">Detalhes</h3>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Tipo</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            <?= match($conteudo['tipo']) {
                                'sermao'     => 'bg-purple-100 text-purple-800',
                                'publicacao' => 'bg-blue-100 text-blue-800',
                                'evento'     => 'bg-green-100 text-green-800',
                                default      => 'bg-gray-100 text-gray-800',
                            } ?>">
                            <?= match($conteudo['tipo']) { 'sermao' => '📖 Sermão', 'publicacao' => '📰 Publicação', 'evento' => '📅 Evento', default => $conteudo['tipo'] } ?>
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Status</span>
                        <span class="px-3 py-1 rounded-full border text-xs font-semibold
                            <?= match($conteudo['status']) {
                                'publicado'    => 'bg-green-100 text-green-800 border-green-200',
                                'rascunho'     => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                'arquivado'    => 'bg-gray-100 text-gray-800 border-gray-200',
                                'pendente'     => 'bg-orange-100 text-orange-800 border-orange-200',
                                'em_andamento' => 'bg-blue-100 text-blue-800 border-blue-200',
                                'concluido'    => 'bg-teal-100 text-teal-800 border-teal-200',
                                default        => 'bg-gray-100 text-gray-800 border-gray-200',
                            } ?>">
                            <?= match($conteudo['status']) {
                                'publicado' => 'Publicado', 'rascunho' => 'Rascunho', 'arquivado' => 'Arquivado',
                                'pendente' => 'Pendente', 'em_andamento' => 'Em andamento', 'concluido' => 'Concluído',
                                default => $conteudo['status']
                            } ?>
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">ID</span>
                        <span class="text-sm font-mono font-semibold text-gray-800"><?= $conteudo['id'] ?></span>
                    </div>

                    <!-- Campos específicos por tipo -->
                    <?php if ($conteudo['tipo'] === 'sermao'): ?>
                        <?php if (!empty($conteudo['pregador'])): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Pregador</span>
                            <span class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($conteudo['pregador']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($conteudo['data'])): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Data</span>
                            <span class="text-sm font-semibold text-gray-800"><?= date('d/m/Y', strtotime($conteudo['data'])) ?></span>
                        </div>
                        <?php endif; ?>

                    <?php elseif ($conteudo['tipo'] === 'publicacao'): ?>
                        <?php if (!empty($conteudo['categoria'])): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Categoria</span>
                            <span class="text-sm font-semibold text-gray-800 capitalize"><?= htmlspecialchars($conteudo['categoria']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($conteudo['publicado_em'])): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Publicado em</span>
                            <span class="text-sm font-semibold text-gray-800"><?= date('d/m/Y H:i', strtotime($conteudo['publicado_em'])) ?></span>
                        </div>
                        <?php endif; ?>

                    <?php elseif ($conteudo['tipo'] === 'evento'): ?>
                        <?php if (!empty($conteudo['local'])): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Local</span>
                            <span class="text-sm font-semibold text-gray-800 text-right max-w-[60%]"><?= htmlspecialchars($conteudo['local']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($conteudo['data_inicio'])): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Início</span>
                            <span class="text-sm font-semibold text-gray-800"><?= date('d/m/Y H:i', strtotime($conteudo['data_inicio'])) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($conteudo['data_fim'])): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Término</span>
                            <span class="text-sm font-semibold text-gray-800"><?= date('d/m/Y H:i', strtotime($conteudo['data_fim'])) ?></span>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <div class="border-t border-gray-100 pt-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Criado em</span>
                            <span class="text-xs text-gray-500"><?= date('d/m/Y H:i', strtotime($conteudo['criado_em'])) ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Atualizado em</span>
                            <span class="text-xs text-gray-500"><?= date('d/m/Y H:i', strtotime($conteudo['atualizado_em'])) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Ações rápidas -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 space-y-3">
                    <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-2">Ações</h3>
                    <a href="/admin/conteudo/<?= $conteudo['id'] ?>/editar"
                        class="flex items-center gap-2 w-full px-4 py-3 bg-indigo-50 text-indigo-700 rounded-xl hover:bg-indigo-100 font-medium transition-all">
                        ✏️ Editar conteúdo
                    </a>
                    <?php if ($conteudo['status'] === 'publicado'): ?>
                    <a href="/conteudo/<?= htmlspecialchars($conteudo['slug']) ?>" target="_blank"
                        class="flex items-center gap-2 w-full px-4 py-3 bg-green-50 text-green-700 rounded-xl hover:bg-green-100 font-medium transition-all">
                        🌐 Ver no site
                    </a>
                    <?php endif; ?>
                    <a href="/admin/conteudo/<?= $conteudo['id'] ?>/deletar"
                        onclick="return confirm('Tem certeza que deseja excluir este conteúdo?')"
                        class="flex items-center gap-2 w-full px-4 py-3 bg-red-50 text-red-700 rounded-xl hover:bg-red-100 font-medium transition-all">
                        🗑️ Excluir
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../../Shared/Views/layout.php";
?>
