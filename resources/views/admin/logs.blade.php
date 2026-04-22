@extends('layouts.admin')

@section('title', 'Logs do Sistema')
@section('page_title', 'Logs de Atividades')
@section('page_subtitle', 'Rastreabilidade total das ações realizadas no portal.')

@section('content')
<!-- Search Bar -->
<section class="bg-white rounded-[2rem] p-6 mb-10 shadow-premium border border-brand-slate-100 flex flex-col md:flex-row md:items-center gap-4 animate-fade-in-up">
    <div class="flex-1 relative">
        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Buscar por usuário, ação ou descrição..." 
               class="w-full pl-12 pr-4 py-3 bg-brand-ice border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
    </div>
</section>

<!-- List Table -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex justify-between items-center mb-10">
        <h3 class="text-2xl font-bold text-brand-slate-900">Histórico de Ações</h3>
        <span class="px-4 py-2 bg-brand-ice rounded-full text-sm font-bold text-brand-slate-600" id="logsCount">0 registros</span>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Data / Hora</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Usuário</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ação</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Descrição</th>
                </tr>
            </thead>
            <tbody id="logsList" class="divide-y divide-brand-slate-50">
                <!-- Data will be loaded via JS -->
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function loadLogs() {
        // Implementação futura conectando com a API de logs
        const container = document.getElementById('logsList');
        // Placeholder data
        const dummyLogs = [
            { data: '21/04/2026 14:15', usuario: 'Admin', acao: 'Login', descricao: 'Acesso ao painel administrativo' },
            { data: '21/04/2026 14:10', usuario: 'Admin', acao: 'Update', descricao: 'Atualização de status da empresa Sorrimed SP' }
        ];
        
        container.innerHTML = dummyLogs.map(log => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6 text-sm font-bold text-brand-slate-600">${log.data}</td>
                <td class="py-6 px-6">
                    <div class="font-bold text-brand-slate-900">${log.usuario}</div>
                </td>
                <td class="py-6 px-6">
                    <span class="px-3 py-1 bg-brand-ice text-brand-slate-600 rounded-full text-[10px] font-bold uppercase tracking-wider">${log.acao}</span>
                </td>
                <td class="py-6 px-6 text-sm text-brand-slate-500">${log.descricao}</td>
            </tr>
        `).join('');
        document.getElementById('logsCount').textContent = `${dummyLogs.length} registros`;
    }

    document.addEventListener('DOMContentLoaded', loadLogs);
</script>
@endpush
