@extends('layouts.empresa')

@section('title', 'Suporte Sorrimed')
@section('page_title', 'Atendimento e Suporte')
@section('page_subtitle', 'Abra novos chamados ou acompanhe suas solicitações.')

@section('top_bar_actions')
<button onclick="showNewTicketModal()" class="bg-brand-slate-800 text-white px-6 py-3 rounded-2xl hover:bg-brand-slate-900 transition-all duration-300 shadow-lg shadow-brand-slate-200 flex items-center space-x-2 font-bold">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
    <span>Abrir Chamado</span>
</button>
@endsection

@section('content')
<!-- Stats Grid -->
<section class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12 animate-fade-in-up">
    <div class="bg-white rounded-[2rem] p-8 mt-5 shadow-premium border-b-4 border-orange-500">
        <h4 class="text-xs font-black text-brand-slate-400 uppercase tracking-widest mb-2">Chamados em Aberto</h4>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="statOpen">0</h3>
    </div>
    <div class="bg-white rounded-[2rem] p-8 mt-5 shadow-premium border-b-4 border-sorrimed-green-500">
        <h4 class="text-xs font-black text-brand-slate-400 uppercase tracking-widest mb-2">Resolvidos</h4>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="statClosed">0</h3>
    </div>
</section>

<!-- List Table -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex justify-between items-center mb-10">
        <h3 class="text-2xl font-bold text-brand-slate-900">Suas Solicitações</h3>
        <span class="px-4 py-2 bg-brand-ice rounded-full text-sm font-bold text-brand-slate-600" id="ticketsCount">0 chamados</span>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Assunto</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Última Atualização</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Status</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody id="ticketsList" class="divide-y divide-brand-slate-50">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function loadTickets() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/chamados', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                renderTickets(data.data.data || data.data);
            }
        } catch (error) { console.error(error); }
    }
    
    function renderTickets(list) {
        const container = document.getElementById('ticketsList');
        container.innerHTML = list.map(t => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6">
                    <div class="font-bold text-brand-slate-900">${t.assunto}</div>
                    <div class="text-xs text-brand-slate-400 line-clamp-1">${t.mensagem}</div>
                </td>
                <td class="py-6 px-6 text-sm font-semibold text-brand-slate-500">
                    ${new Date(t.updated_at).toLocaleDateString('pt-BR')}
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
        document.getElementById('ticketsCount').textContent = `${list.length} chamados`;
        document.getElementById('statOpen').textContent = list.filter(t => t.status === 'aberto').length;
        document.getElementById('statClosed').textContent = list.filter(t => t.status === 'resolvido').length;
    }

    function getStatusDotClass(s) {
        if (s === 'resolvido') return 'bg-sorrimed-green-500';
        if (s === 'em_andamento') return 'bg-sorrimed-blue-500';
        return 'bg-orange-500';
    }

    document.addEventListener('DOMContentLoaded', loadTickets);
</script>
@endpush
