@extends('layouts.empresa')

@section('title', 'Gestão de Funcionários')
@section('page_title', 'Seu Time')
@section('page_subtitle', 'Visualize e gerencie todos os colaboradores da sua empresa.')

@section('top_bar_actions')
<button onclick="showRequestFuncionarioModal()" class="bg-sorrimed-green-500 text-white px-6 py-3 rounded-2xl hover:bg-sorrimed-green-600 transition-all duration-300 shadow-lg shadow-sorrimed-green-100 flex items-center space-x-2 font-bold">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    <span>Solicitar Novo</span>
</button>
@endsection

@section('content')
<!-- Search Section -->
<section class="bg-white rounded-[2rem] p-6 mb-10 shadow-premium border border-brand-slate-100 flex flex-col md:flex-row md:items-center gap-4 animate-fade-in-up">
    <div class="flex-1 relative">
        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Buscar por nome ou CPF..." 
               class="w-full pl-12 pr-4 py-3 bg-brand-ice border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
    </div>
</section>

<!-- List Table -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex justify-between items-center mb-10">
        <h3 class="text-2xl font-bold text-brand-slate-900">Listagem de Colaboradores</h3>
        <span class="px-4 py-2 bg-brand-ice rounded-full text-sm font-bold text-brand-slate-600" id="membersCount">0 carregados</span>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Colaborador</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Cargo e Classificação</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Status</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody id="membersList" class="divide-y divide-brand-slate-50">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function loadMembers() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/funcionarios', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                renderMembers(data.data.data || data.data);
            }
        } catch (error) { console.error(error); }
    }
    
    function renderMembers(list) {
        const container = document.getElementById('membersList');
        container.innerHTML = list.map(f => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6">
                    <div class="font-bold text-brand-slate-900">${f.nome}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase font-black tracking-widest">${f.cpf}</div>
                </td>
                <td class="py-6 px-6">
                    <div class="text-sm font-bold text-brand-slate-900">${f.cargo || 'Geral'}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase tracking-widest font-medium">${f.classificacao || 'N/A'}</div>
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
        document.getElementById('membersCount').textContent = `${list.length} funcionários`;
    }

    document.addEventListener('DOMContentLoaded', loadMembers);
</script>
@endpush
