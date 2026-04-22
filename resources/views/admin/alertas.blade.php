@extends('layouts.admin')

@section('title', 'Gestão de Alertas')
@section('page_title', 'Gestão de Alertas')
@section('page_subtitle', 'Monitore e resolva pendências do sistema.')

@section('top_bar_actions')
<button onclick="showNewAlertaModal()" class="bg-sorrimed-green-500 text-white px-6 py-3 rounded-2xl hover:bg-sorrimed-green-600 transition-all duration-300 shadow-lg shadow-sorrimed-green-100 flex items-center space-x-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
    <span class="font-bold">Novo Alerta</span>
</button>
@endsection

@section('content')
<!-- Search and Filter Bar -->
<section class="bg-white rounded-[2rem] p-6 mb-10 shadow-premium border border-brand-slate-100 flex flex-col md:flex-row md:items-center gap-4 animate-fade-in-up">
    <div class="flex-1 relative">
        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Buscar alertas por título, descrição ou empresa..." 
               onkeyup="searchAlertas()" 
               class="w-full pl-12 pr-4 py-3 bg-brand-ice border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
    </div>
    <div class="flex gap-3">
        <button onclick="showFilters()" class="px-6 py-3 bg-brand-slate-800 text-white rounded-2xl hover:bg-brand-slate-900 transition-colors flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            <span class="font-bold">Filtros</span>
        </button>
    </div>
</section>

<!-- Filters Panel (Animated) -->
<section id="filtersPanel" class="bg-white rounded-[2rem] p-8 mb-10 shadow-premium border border-brand-slate-100 hidden animate-fade-in">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-wider mb-2">Status</label>
            <select id="filterStatus" onchange="filterAlertas()" class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                <option value="">Todos</option>
                <option value="pendente">Pendente</option>
                <option value="em_andamento">Em Andamento</option>
                <option value="resolvido">Resolvido</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-wider mb-2">Prioridade</label>
            <select id="filterPrioridade" onchange="filterAlertas()" class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                <option value="">Todas</option>
                <option value="baixa">Baixa</option>
                <option value="media">Média</option>
                <option value="alta">Alta</option>
                <option value="urgente">Urgente</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-wider mb-2">Tipo</label>
            <select id="filterTipo" onchange="filterAlertas()" class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                <option value="">Todos</option>
                <option value="vencimento_documento">Vencimento de Documento</option>
                <option value="novo_funcionario">Novo Funcionário</option>
                <option value="desligamento">Desligamento</option>
                <option value="outro">Outro</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-wider mb-2">Período</label>
            <select id="filterData" onchange="filterAlertas()" class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                <option value="">Todas as Datas</option>
                <option value="hoje">Hoje</option>
                <option value="semana">Esta Semana</option>
                <option value="mes">Este Mês</option>
            </select>
        </div>
    </div>
    <div class="mt-6 flex justify-end">
        <button onclick="clearFilters()" class="text-sm font-bold text-brand-slate-400 hover:text-brand-slate-600 transition-colors underline decoration-2 underline-offset-4">
            Limpar todos os filtros
        </button>
    </div>
</section>

<!-- Stats Grid -->
<section class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all duration-500">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-sorrimed-blue-50 rounded-xl flex items-center justify-center text-sorrimed-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            </div>
            <span class="text-xs font-bold text-brand-slate-400 uppercase tracking-widest">Total</span>
        </div>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="totalAlertas">0</h3>
        <p class="text-sm text-brand-slate-400 mt-1 font-medium">Alertas registrados</p>
    </div>
    
    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all duration-500">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-xs font-bold text-orange-400 uppercase tracking-widest">Pendente</span>
        </div>
        <h3 class="text-4xl font-bold text-orange-600" id="alertasPendentes">0</h3>
        <p class="text-sm text-brand-slate-400 mt-1 font-medium">Aguardando ação</p>
    </div>
    
    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all duration-500 border-b-4 border-red-500">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
            </div>
            <span class="text-xs font-bold text-red-400 uppercase tracking-widest">Crítico</span>
        </div>
        <h3 class="text-4xl font-bold text-red-600" id="alertasUrgentes">0</h3>
        <p class="text-sm text-brand-slate-400 mt-1 font-medium">Prioridade Máxima</p>
    </div>
    
    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all duration-500">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-sorrimed-green-50 rounded-xl flex items-center justify-center text-sorrimed-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-xs font-bold text-sorrimed-green-400 uppercase tracking-widest">Resolvido</span>
        </div>
        <h3 class="text-4xl font-bold text-sorrimed-green-600" id="resolvidosHoje">0</h3>
        <p class="text-sm text-brand-slate-400 mt-1 font-medium">Concluídos hoje</p>
    </div>
</section>

<!-- Table Section -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex justify-between items-center mb-10">
        <h3 class="text-2xl font-bold text-brand-slate-900">Listagem de Alertas</h3>
        <span class="px-4 py-2 bg-brand-ice rounded-full text-sm font-bold text-brand-slate-600" id="alertasCount">0 alertas encontrados</span>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Título e Descrição</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Tipo</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Origem</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Prioridade</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Status</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody id="alertasList" class="divide-y divide-brand-slate-50">
                <!-- Content will be loaded via JavaScript -->
            </tbody>
        </table>
    </div>
    
    <div id="noAlertas" class="text-center py-20 text-brand-slate-400 hidden">
        <div class="w-24 h-24 bg-brand-ice rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-brand-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        </div>
        <p class="text-xl font-bold text-brand-slate-600">Nenhum alerta encontrado</p>
        <p class="text-sm">Tente ajustar seus filtros ou buscar por outros termos.</p>
    </div>
</section>

<!-- New Alerta Modal (Elite Styled) -->
<div id="newAlertaModal" class="fixed inset-0 bg-brand-slate-900/60 backdrop-blur-sm hidden z-50 flex items-center justify-center p-6" x-cloak>
    <div class="bg-white rounded-[2.5rem] p-10 max-w-2xl w-full mx-4 shadow-2xl animate-modal-in transition-all overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-sorrimed-green-400 to-sorrimed-blue-400"></div>
        
        <div class="flex justify-between items-center mb-8">
            <div>
                <h3 class="text-3xl font-bold text-brand-slate-900">Novo Alerta</h3>
                <p class="text-brand-slate-500 font-medium">Preencha os dados do alerta.</p>
            </div>
            <button onclick="closeNewAlertaModal()" class="w-12 h-12 bg-brand-ice rounded-2xl flex items-center justify-center text-brand-slate-400 hover:text-brand-slate-600 transition-all hover:bg-brand-slate-50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="newAlertaForm" onsubmit="createAlerta(event)" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Título do Alerta *</label>
                    <input type="text" name="titulo" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Tipo *</label>
                    <select name="tipo" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                        <option value="">Selecione</option>
                        <option value="vencimento_documento">Vencimento de Documento</option>
                        <option value="novo_funcionario">Novo Funcionário</option>
                        <option value="desligamento">Desligamento</option>
                        <option value="outro">Outro</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Prioridade *</label>
                    <select name="prioridade" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                        <option value="">Selecione</option>
                        <option value="baixa">Baixa</option>
                        <option value="media">Média</option>
                        <option value="alta">Alta</option>
                        <option value="urgente">Urgente</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Descrição Detalhada *</label>
                <textarea name="descricao" rows="4" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none resize-none"></textarea>
            </div>
            
            <div class="flex justify-end space-x-4 pt-6 border-t border-brand-slate-50">
                <button type="button" onclick="closeNewAlertaModal()" class="px-8 py-3 text-brand-slate-400 font-bold hover:text-brand-slate-600 transition-colors">
                    Cancelar
                </button>
                <button type="submit" class="bg-sorrimed-green-500 text-white px-10 py-3 rounded-2xl font-bold hover:bg-sorrimed-green-600 shadow-lg shadow-sorrimed-green-100 transition-all">
                    Criar Alerta
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let alertas = [];
    let filteredAlertas = [];
    
    async function loadAlertas() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/alertas', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            
            if (data.success) {
                alertas = data.data;
                filteredAlertas = [...alertas];
                renderAlertas();
                updateStatistics();
            }
        } catch (error) {
            console.error('Error loading alertas:', error);
        }
    }
    
    function renderAlertas() {
        const container = document.getElementById('alertasList');
        const noAlertas = document.getElementById('noAlertas');
        
        if (filteredAlertas.length === 0) {
            container.innerHTML = '';
            noAlertas.classList.remove('hidden');
            return;
        }
        
        noAlertas.classList.add('hidden');
        container.innerHTML = filteredAlertas.map(alerta => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6">
                    <div>
                        <div class="font-bold text-brand-slate-900 group-hover:text-sorrimed-blue-600 transition-colors">${alerta.titulo}</div>
                        <div class="text-sm text-brand-slate-400 line-clamp-1">${alerta.descricao}</div>
                    </div>
                </td>
                <td class="py-6 px-6">
                    <span class="px-3 py-1 bg-brand-ice text-brand-slate-600 rounded-full text-[10px] font-bold uppercase tracking-wider">
                        ${getTipoLabel(alerta.tipo)}
                    </span>
                </td>
                <td class="py-6 px-6">
                    <div class="font-bold text-xs text-brand-slate-600">${alerta.empresa?.nome_fantasia || 'Sistema'}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase tracking-widest">${alerta.funcionario?.nome || '-'}</div>
                </td>
                <td class="py-6 px-6">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest ${getPrioridadeClass(alerta.prioridade)}">
                        ${alerta.prioridade}
                    </span>
                </td>
                <td class="py-6 px-6">
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full ${getStatusDotClass(alerta.status)}"></span>
                        <span class="text-sm font-bold text-brand-slate-600">${getStatusLabel(alerta.status)}</span>
                    </div>
                </td>
                <td class="py-6 px-6">
                    <div class="flex space-x-2">
                        <button onclick="viewAlerta(${alerta.id})" class="p-2 bg-brand-ice text-brand-slate-400 rounded-xl hover:bg-sorrimed-blue-500 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                        ${alerta.status !== 'resolvido' ? `
                            <button onclick="showResolveModal(${alerta.id})" class="p-2 bg-sorrimed-green-50 text-sorrimed-green-500 rounded-xl hover:bg-sorrimed-green-500 hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `).join('');
        
        document.getElementById('alertasCount').textContent = `${filteredAlertas.length} alerta${filteredAlertas.length !== 1 ? 's' : ''} encontrados`;
    }
    
    function updateStatistics() {
        const total = alertas.length;
        const pendentes = alertas.filter(a => a.status === 'pendente').length;
        const urgentes = alertas.filter(a => a.status === 'pendente' && a.prioridade === 'urgente').length;
        
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const resolvidosHoje = alertas.filter(a => {
            return a.status === 'resolvido' && a.resolvido_em && 
                   new Date(a.resolvido_em) >= today;
        }).length;
        
        document.getElementById('totalAlertas').textContent = total;
        document.getElementById('alertasPendentes').textContent = pendentes;
        document.getElementById('alertasUrgentes').textContent = urgentes;
        document.getElementById('resolvidosHoje').textContent = resolvidosHoje;
    }
    
    function searchAlertas() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        filteredAlertas = alertas.filter(alerta => 
            alerta.titulo.toLowerCase().includes(search) ||
            alerta.descricao.toLowerCase().includes(search) ||
            alerta.empresa?.nome_fantasia?.toLowerCase().includes(search)
        );
        renderAlertas();
    }
    
    function filterAlertas() {
        const status = document.getElementById('filterStatus').value;
        const prioridade = document.getElementById('filterPrioridade').value;
        const tipo = document.getElementById('filterTipo').value;
        const data = document.getElementById('filterData').value;
        
        filteredAlertas = alertas.filter(alerta => {
            const matchStatus = !status || alerta.status === status;
            const matchPrioridade = !prioridade || alerta.prioridade === prioridade;
            const matchTipo = !tipo || alerta.tipo === tipo;
            
            let matchData = true;
            if (data) {
                const alertDate = new Date(alerta.data_alerta);
                const today = new Date();
                switch (data) {
                    case 'hoje': matchData = alertDate.toDateString() === today.toDateString(); break;
                    case 'semana': matchData = alertDate >= new Date(today.getTime() - 7 * 86400000); break;
                    case 'mes': matchData = alertDate >= new Date(today.getTime() - 30 * 86400000); break;
                }
            }
            return matchStatus && matchPrioridade && matchTipo && matchData;
        });
        renderAlertas();
    }
    
    function getPrioridadeClass(p) {
        if (p === 'urgente') return 'bg-red-500 text-white';
        if (p === 'alta') return 'bg-orange-500 text-white';
        if (p === 'media') return 'bg-sorrimed-blue-500 text-white';
        return 'bg-brand-slate-200 text-brand-slate-600';
    }
    
    function getStatusDotClass(s) {
        if (s === 'resolvido') return 'bg-sorrimed-green-500';
        if (s === 'em_andamento') return 'bg-sorrimed-blue-500';
        return 'bg-orange-500';
    }
    
    function getTipoLabel(t) { return t.replace(/_/g, ' '); }
    function getStatusLabel(s) { return s.replace(/_/g, ' '); }
    
    function showFilters() { document.getElementById('filtersPanel').classList.toggle('hidden'); }
    function clearFilters() { 
        document.getElementById('filterStatus').value = ''; 
        document.getElementById('filterPrioridade').value = ''; 
        document.getElementById('filterTipo').value = ''; 
        document.getElementById('filterData').value = ''; 
        document.getElementById('searchInput').value = '';
        filteredAlertas = [...alertas]; renderAlertas(); 
    }
    
    function showNewAlertaModal() { document.getElementById('newAlertaModal').classList.remove('hidden'); }
    function closeNewAlertaModal() { document.getElementById('newAlertaModal').classList.add('hidden'); document.getElementById('newAlertaForm').reset(); }

    document.addEventListener('DOMContentLoaded', loadAlertas);
</script>
@endpush
