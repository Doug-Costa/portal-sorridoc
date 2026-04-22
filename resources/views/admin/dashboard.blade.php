@extends('layouts.admin')

@section('title', 'Painel Administrativo')
@section('page_title', 'Olá, Administrador')
@section('page_subtitle', 'Bem-vindo de volta ao seu painel.')

@section('content')
<!-- Stats Grid -->
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12 animate-fade-in-up">
    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all duration-500">
        <div class="w-14 h-14 bg-sorrimed-blue-50 rounded-2xl flex items-center justify-center mb-6 text-sorrimed-blue-500 group-hover:bg-sorrimed-blue-500 group-hover:text-white transition-all duration-500">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-wider mb-1">Empresas</p>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="totalEmpresas">-</h3>
    </div>

    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all duration-500">
        <div class="w-14 h-14 bg-sorrimed-green-50 rounded-2xl flex items-center justify-center mb-6 text-sorrimed-green-500 group-hover:bg-sorrimed-green-500 group-hover:text-white transition-all duration-500">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-wider mb-1">Funcionários</p>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="funcionariosAtivos">-</h3>
    </div>

    <div class="bg-white rounded-[2rem] p-8 shadow-premium group hover:shadow-premium-hover transition-all duration-500">
        <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mb-6 text-purple-500 group-hover:bg-purple-500 group-hover:text-white transition-all duration-500">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-wider mb-1">Documentos</p>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="totalDocumentos">-</h3>
    </div>

    <div class="bg-red-500 rounded-[2rem] p-8 shadow-2xl group hover:-translate-y-1 transition-all duration-500">
        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-6 text-white">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
        </div>
        <p class="text-sm font-bold text-white/70 uppercase tracking-wider mb-1">Urgentes</p>
        <h3 class="text-4xl font-bold text-white" id="alertasUrgentes">-</h3>
    </div>
</section>

<!-- Dynamic Content -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
    <!-- Recent Activity Table -->
    <div class="bg-white rounded-[2.5rem] p-8 shadow-premium overflow-hidden">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-2xl font-bold text-brand-slate-900">Atividades Recentes</h3>
            <a href="/admin/logs" class="text-sm font-bold text-sorrimed-blue-600 hover:text-sorrimed-blue-700">Ver todos</a>
        </div>
        <div id="logsRecentes" class="space-y-4">
            <!-- Loaded via JS -->
        </div>
    </div>

    <!-- Recent Tickets -->
    <div class="bg-white rounded-[2.5rem] p-8 shadow-premium">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-2xl font-bold text-brand-slate-900">Chamados Abertos</h3>
            <a href="/admin/chamados" class="text-sm font-bold text-sorrimed-green-600 hover:text-sorrimed-green-700">Ir para Chamados</a>
        </div>
        <div id="chamadosRecentes" class="space-y-4">
            <!-- Loaded via JS -->
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function loadDashboard() {
        try {
            const token = localStorage.getItem('token');
            if (!token) { window.location.href = '/'; return; }

            const response = await fetch('/api/dashboard', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            
            if (data.success) {
                const stats = data.data.stats;
                document.getElementById('totalEmpresas').textContent = stats.total_empresas;
                document.getElementById('funcionariosAtivos').textContent = stats.funcionarios_ativos;
                document.getElementById('totalDocumentos').textContent = stats.total_documentos;
                document.getElementById('alertasUrgentes').textContent = stats.alertas_urgentes;

                updateActivity(data.data.empresas_recentes);
                updateTickets(data.data.chamados_recentes);
            }
        } catch (error) {
            console.error('Error loading dashboard:', error);
        }
    }

    function updateActivity(companies) {
        const container = document.getElementById('logsRecentes');
        if (companies.length === 0) { container.innerHTML = '<p class="text-brand-slate-400 py-4">Nenhuma atividade recente.</p>'; return; }
        
        container.innerHTML = companies.map(c => `
            <div class="flex items-center space-x-4 p-4 rounded-2xl hover:bg-brand-ice transition-colors group">
                <div class="w-12 h-12 bg-sorrimed-green-50 rounded-xl flex items-center justify-center text-sorrimed-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="font-bold text-brand-slate-900">Nova Empresa Cadastrada</p>
                    <p class="text-sm text-brand-slate-500">${c.razao_social}</p>
                </div>
            </div>
        `).join('');
    }

    function updateTickets(tickets) {
        const container = document.getElementById('chamadosRecentes');
        if (tickets.length === 0) { container.innerHTML = '<p class="text-brand-slate-400 py-4">Nenhum chamado aberto.</p>'; return; }
        
        container.innerHTML = tickets.map(t => `
            <div class="flex items-center justify-between p-4 rounded-2xl bg-brand-ice border border-brand-slate-100 group hover:border-sorrimed-blue-200 transition-all">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-white rounded-lg shadow-sm flex items-center justify-center text-sorrimed-blue-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-brand-slate-900">${t.assunto}</p>
                        <p class="text-xs text-brand-slate-400 font-bold uppercase">${t.empresa?.nome_fantasia || 'Empresa'}</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-white rounded-full text-xs font-bold shadow-sm">Pendente</span>
            </div>
        `).join('');
    }

    document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
@endpush
