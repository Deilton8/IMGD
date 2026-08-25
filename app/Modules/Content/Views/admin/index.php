<?php ob_start(); ?>

<div x-data="contentDashboard()" x-cloak
    class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50/30 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
                <div>
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-14 h-14 bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl flex items-center justify-center shadow-lg">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Gerenciar Conteúdos</h1>
                            <p class="text-gray-600 mt-1">Sermões, publicações e eventos em um só lugar</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/admin/conteudo/criar"
                        class="group inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white px-6 py-3.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <svg class="w-5 h-5 transform group-hover:rotate-90 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Novo Conteúdo
                    </a>
                </div>
            </div>

            <!-- Mensagem Flash -->
            <?php /* Mensagens flash agora são exibidas de forma unificada em Shared/Views/layout.php */ ?>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <!-- Total -->
                <div class="bg-white rounded-2xl p-5 border border-indigo-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Total</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1" x-text="items.length"></p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-100 to-purple-200 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                        </div>
                    </div>
                </div>
                <!-- Sermões -->
                <div class="bg-white rounded-2xl p-5 border border-purple-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Sermões</p>
                            <p class="text-3xl font-bold text-purple-600 mt-1" x-text="countTipo('sermao')"></p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">📖</div>
                    </div>
                </div>
                <!-- Publicações -->
                <div class="bg-white rounded-2xl p-5 border border-blue-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Publicações</p>
                            <p class="text-3xl font-bold text-blue-600 mt-1" x-text="countTipo('publicacao')"></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-2xl">📰</div>
                    </div>
                </div>
                <!-- Eventos -->
                <div class="bg-white rounded-2xl p-5 border border-green-200 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Eventos</p>
                            <p class="text-3xl font-bold text-green-600 mt-1" x-text="countTipo('evento')"></p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl">📅</div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Busca -->
                    <div class="relative">
                        <input type="text" x-model="search" placeholder="Buscar conteúdo..."
                            class="w-full pl-10 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white transition-all duration-300">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                        </svg>
                    </div>
                    <!-- Tipo -->
                    <div class="relative">
                        <select x-model="filterTipo"
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white appearance-none cursor-pointer transition-all duration-300">
                            <option value="">Todos os tipos</option>
                            <option value="sermao">📖 Sermão</option>
                            <option value="publicacao">📰 Publicação</option>
                            <option value="evento">📅 Evento</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                    <!-- Status -->
                    <div class="relative">
                        <select x-model="filterStatus"
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 hover:bg-white focus:bg-white appearance-none cursor-pointer transition-all duration-300">
                            <option value="">Todos os status</option>
                            <option value="rascunho">📝 Rascunho</option>
                            <option value="publicado">🌐 Publicado</option>
                            <option value="arquivado">📁 Arquivado</option>
                            <option value="pendente">⏳ Pendente</option>
                            <option value="em_andamento">▶️ Em andamento</option>
                            <option value="concluido">✅ Concluído</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                    <!-- Limpar -->
                    <button @click="clearFilters"
                        class="px-4 py-3.5 border border-gray-300 text-gray-700 rounded-xl hover:border-gray-400 hover:shadow-md transition-all duration-300 font-medium">
                        🗑️ Limpar Filtros
                    </button>
                </div>

                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                    <span class="text-sm text-gray-600">
                        <span class="font-semibold" x-text="filteredItems.length"></span> conteúdo(s) encontrado(s)
                    </span>
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">Ordenar por:</label>
                        <select x-model="sortField" class="text-sm px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50">
                            <option value="criado_em">Data de criação</option>
                            <option value="titulo">Título</option>
                            <option value="tipo">Tipo</option>
                            <option value="data_inicio">Data início</option>
                            <option value="data">Data</option>
                        </select>
                        <button @click="sortDir = sortDir === 'asc' ? 'desc' : 'asc'"
                            class="p-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors">
                            <svg class="w-4 h-4" :class="sortDir === 'asc' ? 'rotate-0' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-50 to-indigo-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Título</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipo</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Data</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <!-- Vazio -->
                        <template x-if="paginatedItems.length === 0">
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center text-gray-400">
                                    <div class="flex flex-col items-center gap-3">
                                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-lg font-medium">Nenhum conteúdo encontrado</p>
                                        <p class="text-sm">Tente ajustar os filtros ou crie um novo conteúdo.</p>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <!-- Linhas -->
                        <template x-for="item in paginatedItems" :key="item.id">
                            <tr class="hover:bg-indigo-50/40 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <a :href="`/admin/conteudo/${item.id}`"
                                            class="font-semibold text-gray-900 hover:text-indigo-600 transition-colors truncate max-w-xs"
                                            x-text="item.titulo"></a>
                                        <span class="text-xs text-gray-400 mt-0.5" x-text="item.slug"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="getTipoClasses(item.tipo)"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold">
                                        <span x-text="getTipoEmoji(item.tipo)"></span>
                                        <span x-text="getTipoLabel(item.tipo)"></span>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="getStatusClasses(item.status)"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border">
                                        <span class="w-1.5 h-1.5 rounded-full" :class="getStatusDot(item.status)"></span>
                                        <span x-text="getStatusLabel(item.status)"></span>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600" x-text="getDateLabel(item)"></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 opacity-70 group-hover:opacity-100 transition-opacity">
                                        <a :href="`/admin/conteudo/${item.id}`"
                                            class="p-2 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all" title="Ver">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a :href="`/admin/conteudo/${item.id}/editar`"
                                            class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Editar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <button @click="confirmDelete(item)"
                                            class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Deletar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Paginação -->
            <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between bg-gray-50">
                <span class="text-sm text-gray-600">
                    Mostrando <span class="font-semibold" x-text="startIndex + 1"></span>–<span class="font-semibold" x-text="endIndex"></span>
                    de <span class="font-semibold" x-text="filteredItems.length"></span>
                </span>
                <div class="flex items-center gap-2">
                    <button @click="currentPage--" :disabled="currentPage === 1"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition-all">
                        ← Anterior
                    </button>
                    <template x-for="page in visiblePages" :key="page">
                        <button @click="currentPage = page"
                            :class="currentPage === page ? 'bg-indigo-600 text-white border-indigo-600' : 'border-gray-300 text-gray-700 hover:bg-gray-100'"
                            class="w-9 h-9 border rounded-lg text-sm font-medium transition-all"
                            x-text="page"></button>
                    </template>
                    <button @click="currentPage++" :disabled="currentPage === totalPages"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition-all">
                        Próximo →
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmação de exclusão -->
    <div x-show="showDeleteModal" x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4" @click.stop>
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Confirmar Exclusão</h3>
                    <p class="text-gray-600 text-sm mt-1">Esta ação não pode ser desfeita.</p>
                </div>
            </div>
            <p class="text-gray-700 mb-8">
                Deseja excluir o conteúdo
                <span class="font-semibold text-gray-900" x-text="itemToDelete?.titulo"></span>?
            </p>
            <div class="flex justify-end gap-3">
                <button @click="showDeleteModal = false"
                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-all">
                    Cancelar
                </button>
                <a :href="`/admin/conteudo/${itemToDelete?.id}/deletar`"
                    class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl">
                    Excluir
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function contentDashboard() {
        return {
            search: '',
            filterTipo: '',
            filterStatus: '',
            showDeleteModal: false,
            itemToDelete: null,
            currentPage: 1,
            pageSize: 10,
            sortField: 'criado_em',
            sortDir: 'desc',
            items: <?= json_encode($conteudos, JSON_UNESCAPED_UNICODE) ?>,

            countTipo(tipo) {
                return this.items.filter(i => i.tipo === tipo).length;
            },

            get filteredItems() {
                let list = this.items.filter(item => {
                    const matchSearch = !this.search ||
                        item.titulo?.toLowerCase().includes(this.search.toLowerCase()) ||
                        item.conteudo?.toLowerCase().includes(this.search.toLowerCase()) ||
                        item.pregador?.toLowerCase().includes(this.search.toLowerCase());
                    const matchTipo   = !this.filterTipo   || item.tipo   === this.filterTipo;
                    const matchStatus = !this.filterStatus || item.status === this.filterStatus;
                    return matchSearch && matchTipo && matchStatus;
                });

                list.sort((a, b) => {
                    let aVal = a[this.sortField] ?? '';
                    let bVal = b[this.sortField] ?? '';
                    if (aVal < bVal) return this.sortDir === 'asc' ? -1 : 1;
                    if (aVal > bVal) return this.sortDir === 'asc' ? 1 : -1;
                    return 0;
                });

                return list;
            },

            get paginatedItems() {
                return this.filteredItems.slice(this.startIndex, this.endIndex);
            },

            get totalPages() { return Math.max(1, Math.ceil(this.filteredItems.length / this.pageSize)); },
            get startIndex() { return (this.currentPage - 1) * this.pageSize; },
            get endIndex()   { return Math.min(this.startIndex + this.pageSize, this.filteredItems.length); },

            get visiblePages() {
                const total = this.totalPages;
                let start = Math.max(1, this.currentPage - 2);
                let end   = Math.min(total, start + 4);
                if (end - start < 4) start = Math.max(1, end - 4);
                const pages = [];
                for (let i = start; i <= end; i++) pages.push(i);
                return pages;
            },

            clearFilters() {
                this.search = this.filterTipo = this.filterStatus = '';
                this.currentPage = 1;
            },

            confirmDelete(item) {
                this.itemToDelete = item;
                this.showDeleteModal = true;
            },

            getDateLabel(item) {
                const d = item.data_inicio || item.publicado_em || item.data || item.criado_em;
                if (!d) return '—';
                return new Date(d).toLocaleDateString('pt-BR');
            },

            getTipoLabel(tipo) {
                return { sermao: 'Sermão', publicacao: 'Publicação', evento: 'Evento' }[tipo] || tipo;
            },

            getTipoEmoji(tipo) {
                return { sermao: '📖', publicacao: '📰', evento: '📅' }[tipo] || '📄';
            },

            getTipoClasses(tipo) {
                return {
                    sermao:     'bg-purple-100 text-purple-800',
                    publicacao: 'bg-blue-100 text-blue-800',
                    evento:     'bg-green-100 text-green-800',
                }[tipo] || 'bg-gray-100 text-gray-800';
            },

            getStatusClasses(status) {
                return {
                    publicado:    'bg-green-100 text-green-800 border-green-200',
                    rascunho:     'bg-yellow-100 text-yellow-800 border-yellow-200',
                    arquivado:    'bg-gray-100 text-gray-800 border-gray-200',
                    pendente:     'bg-orange-100 text-orange-800 border-orange-200',
                    em_andamento: 'bg-blue-100 text-blue-800 border-blue-200',
                    concluido:    'bg-teal-100 text-teal-800 border-teal-200',
                }[status] || 'bg-gray-100 text-gray-800 border-gray-200';
            },

            getStatusDot(status) {
                return {
                    publicado: 'bg-green-500', rascunho: 'bg-yellow-500',
                    arquivado: 'bg-gray-500',  pendente: 'bg-orange-500',
                    em_andamento: 'bg-blue-500', concluido: 'bg-teal-500',
                }[status] || 'bg-gray-400';
            },

            getStatusLabel(status) {
                return {
                    publicado: 'Publicado', rascunho: 'Rascunho', arquivado: 'Arquivado',
                    pendente: 'Pendente', em_andamento: 'Em andamento', concluido: 'Concluído',
                }[status] || status;
            },
        }
    }
</script>

<?php
$content = ob_get_clean();
include __DIR__ . "/../../../Shared/Views/layout.php";
?>
