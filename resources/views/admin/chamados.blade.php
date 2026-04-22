@extends('layouts.admin')

@section('title', 'Gestão de Chamados')
@section('page_title', 'Suporte e Chamados')
@section('page_subtitle', 'Atenda às solicitações das empresas e funcionários.')

@section('content')
<!-- Search and Filter -->
<section class="bg-white rounded-[2rem] p-6 mb-10 shadow-premium border border-brand-slate-100 flex flex-col md:flex-row md:items-center gap-4 animate-fade-in-up">
    <div class="flex-1 relative">
        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
        <input type="text" id="searchInput" placeholder="Buscar por assunto, empresa ou mensagem..." 
               onkeyup="searchChamados()" 
               class="w-full pl-12 pr-4 py-3 bg-brand-ice border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
    </div>
</section>

<!-- Stats Grid -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="bg-white rounded-[2rem] p-8 shadow-premium border-b-4 border-orange-500">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-4xl font-bold text-orange-600" id="chamadosAbertos">0</h3>
            <span class="px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-xs font-bold uppercase">Abertos</span>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-widest">Aguardando atendimento</p>
    </div>
    
    <div class="bg-white rounded-[2rem] p-8 shadow-premium border-b-4 border-sorrimed-blue-500">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-4xl font-bold text-sorrimed-blue-600" id="chamadosAndamento">0</h3>
            <span class="px-3 py-1 bg-sorrimed-blue-50 text-sorrimed-blue-600 rounded-full text-xs font-bold uppercase">Andamento</span>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-widest">Sendo processados</p>
    </div>

    <div class="bg-white rounded-[2rem] p-8 shadow-premium border-b-4 border-sorrimed-green-500">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-4xl font-bold text-sorrimed-green-600" id="chamadosResolvidos">0</h3>
            <span class="px-3 py-1 bg-sorrimed-green-50 text-sorrimed-green-600 rounded-full text-xs font-bold uppercase">Concluídos</span>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-widest">Resolvidos hoje</p>
    </div>
</section>

<!-- List Table -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex justify-between items-center mb-10">
        <h3 class="text-2xl font-bold text-brand-slate-900">Listagem de Chamados</h3>
        <span class="px-4 py-2 bg-brand-ice rounded-full text-sm font-bold text-brand-slate-600" id="chamadosCount">0 chamados</span>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Assunto e Mensagem</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Solicitante</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Prioridade</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Status</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody id="chamadosList" class="divide-y divide-brand-slate-50">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let chamados = [];
    async function loadChamados() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/chamados', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                chamados = data.data; renderChamados(); updateStatistics();
            }
        } catch (error) { console.error(error); }
    }
    
    function renderChamados() {
        const container = document.getElementById('chamadosList');
        container.innerHTML = chamados.map(t => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6">
                    <div class="font-bold text-brand-slate-900">${t.assunto}</div>
                    <div class="text-xs text-brand-slate-400 line-clamp-1">${t.mensagem}</div>
                </td>
                <td class="py-6 px-6">
                    <div class="text-sm font-bold text-brand-slate-900">${t.empresa?.nome_fantasia || 'Externo'}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase tracking-widest">${t.funcionario?.nome || '-'}</div>
                </td>
                <td class="py-6 px-6">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest ${t.prioridade === 'alta' ? 'bg-red-500 text-white' : 'bg-brand-slate-200 text-brand-slate-600'}">
                        ${t.prioridade}
                    </span>
                </td>
                <td class="py-6 px-6">
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full ${getStatusDotClass(t.status)}"></span>
                        <span class="text-xs font-bold text-brand-slate-600 uppercase tracking-widest">${t.status}</span>
                    </div>
                </td>
                <td class="py-6 px-6">
                    <button class="p-2 bg-brand-ice text-brand-slate-400 rounded-xl hover:bg-sorrimed-blue-500 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function updateStatistics() {
        document.getElementById('chamadosAbertos').textContent = chamados.filter(t => t.status === 'aberto').length;
        document.getElementById('chamadosAndamento').textContent = chamados.filter(t => t.status === 'em_andamento').length;
        document.getElementById('chamadosResolvidos').textContent = chamados.filter(t => t.status === 'resolvido').length;
    }

    function getStatusDotClass(s) {
        if (s === 'resolvido') return 'bg-sorrimed-green-500';
        if (s === 'em_andamento') return 'bg-sorrimed-blue-500';
        return 'bg-orange-500';
    }

    document.addEventListener('DOMContentLoaded', loadChamados);
</script>
@endpush
