@extends('layouts.empresa')

@section('title', 'Dashboard')
@section('page_title', 'Olá, Parceiro')
@section('page_subtitle', 'Bem-vindo ao painel de gestão Sorrimed.')

@section('top_bar_actions')
<button onclick="showRequestFuncionarioModal()" class="bg-sorrimed-blue-500 text-white px-6 py-3 rounded-2xl hover:bg-sorrimed-blue-600 transition-all duration-300 shadow-lg shadow-sorrimed-blue-100 flex items-center space-x-2 font-bold">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    <span>Solicitar Funcionário</span>
</button>
@endsection

@section('content')
<!-- Stats Grid -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12 animate-fade-in-up">
    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all">
        <div class="w-14 h-14 bg-sorrimed-blue-50 rounded-2xl flex items-center justify-center mb-6 text-sorrimed-blue-500 group-hover:bg-sorrimed-blue-500 group-hover:text-white transition-all">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-widest mb-1">Time Total</p>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="statTotalTime">0</h3>
    </div>

    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all">
        <div class="w-14 h-14 bg-sorrimed-green-50 rounded-2xl flex items-center justify-center mb-6 text-sorrimed-green-500 group-hover:bg-sorrimed-green-500 group-hover:text-white transition-all">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-widest mb-1">Ativos</p>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="statAtivos">0</h3>
    </div>

    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all">
        <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mb-6 text-purple-500 group-hover:bg-purple-500 group-hover:text-white transition-all">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-widest mb-1">Documentos</p>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="statDocs">0</h3>
    </div>
</section>

<!-- Team Overview -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <h3 class="text-2xl font-bold text-brand-slate-900">Resumo do Time</h3>
        <div class="relative w-full md:w-80">
            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="text" id="memberSearch" placeholder="Buscar por nome ou CPF..." 
                   class="w-full pl-12 pr-4 py-3 bg-brand-ice border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
        </div>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Colaborador</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Cargo</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Status</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody id="teamList" class="divide-y divide-brand-slate-50">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function initDashboard() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/me', { headers: { 'Authorization': `Bearer ${token}` } });
            const data = await response.json();
            // Implementação real buscaria dados específicos da empresa
            loadTeam();
        } catch (e) { console.error(e); }
    }

    async function loadTeam() {
        const token = localStorage.getItem('token');
        const response = await fetch('/api/funcionarios', { headers: { 'Authorization': `Bearer ${token}` } });
        const data = await response.json();
        if (data.success) {
            renderTeam(data.data.data || data.data);
            updateStats(data.data.data || data.data);
        }
    }

    function renderTeam(list) {
        const container = document.getElementById('teamList');
        container.innerHTML = list.slice(0, 5).map(f => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6">
                    <div class="font-bold text-brand-slate-900">${f.nome}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase font-black tracking-widest">${f.cpf}</div>
                </td>
                <td class="py-6 px-6">
                    <span class="text-sm font-bold text-brand-slate-600">${f.cargo || 'Geral'}</span>
                </td>
                <td class="py-6 px-6">
                     <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full ${f.status === 'ativo' ? 'bg-sorrimed-green-500' : 'bg-red-500'}"></span>
                        <span class="text-xs font-bold text-brand-slate-600 uppercase tracking-widest">${f.status}</span>
                    </div>
                </td>
                <td class="py-6 px-6">
                    <button class="p-2 bg-brand-ice text-brand-slate-400 rounded-xl hover:bg-sorrimed-blue-500 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm-3 9c4.478 0 8.268-2.943 9.542-7-1.274-4.057-5.064-7-9.542-7-4.477 0-8.268 2.943-9.542 7 1.274 4.057 5.064 7 9.542 7z"></path></svg>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function updateStats(list) {
        document.getElementById('statTotalTime').textContent = list.length;
        document.getElementById('statAtivos').textContent = list.filter(f => f.status === 'ativo').length;
        document.getElementById('statDocs').textContent = list.length * 3; // Mock
    }

    document.addEventListener('DOMContentLoaded', initDashboard);
</script>
@endpush
