@extends('layouts.admin')

@section('title', 'Gestão de Funcionários')
@section('page_title', 'Funcionários')
@section('page_subtitle', 'Gerencie o quadro de colaboradores de todas as empresas.')

@section('top_bar_actions')
<button onclick="showNewFuncionarioModal()" class="bg-sorrimed-green-500 text-white px-6 py-3 rounded-2xl hover:bg-sorrimed-green-600 transition-all duration-300 shadow-lg shadow-sorrimed-green-100 flex items-center space-x-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
    <span class="font-bold">Cadastrar Funcionário</span>
</button>
@endsection

@section('content')
<!-- Search and Filter -->
<section class="bg-white rounded-[2rem] p-6 mb-10 shadow-premium border border-brand-slate-100 flex flex-col md:flex-row md:items-center gap-4 animate-fade-in-up">
    <div class="flex-1 relative">
        <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <input type="text" id="searchInput" placeholder="Buscar por nome, CPF ou empresa..." 
               class="w-full pl-12 pr-4 py-3 bg-brand-ice border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
    </div>
</section>

<!-- List Table -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex justify-between items-center mb-10">
        <h3 class="text-2xl font-bold text-brand-slate-900">Listagem de Colaboradores</h3>
        <span class="px-4 py-2 bg-brand-ice rounded-full text-sm font-bold text-brand-slate-600" id="funcionariosCount">0 funcionários</span>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Nome do Colaborador</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">CPF / Cargo</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Empresa</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Status</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody id="funcionariosList" class="divide-y divide-brand-slate-50">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</section>

<!-- New Funcionario Modal -->
<div id="newFuncionarioModal" class="fixed inset-0 bg-brand-slate-900/60 backdrop-blur-sm hidden z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[2.5rem] p-10 max-w-4xl w-full mx-4 shadow-2xl overflow-y-auto max-h-[90vh] relative">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-sorrimed-green-400 to-sorrimed-blue-400"></div>
        
        <div class="flex justify-between items-center mb-8">
            <h3 class="text-3xl font-bold text-brand-slate-900">Novo Funcionário</h3>
            <button onclick="closeNewFuncionarioModal()" class="w-12 h-12 bg-brand-ice rounded-2xl flex items-center justify-center text-brand-slate-400 hover:text-brand-slate-600 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="newFuncionarioForm" onsubmit="createFuncionario(event)" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Nome Completo *</label>
                    <input type="text" name="nome" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">CPF *</label>
                    <input type="text" name="cpf" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Empresa *</label>
                    <select name="empresa_id" id="new_empresa_select" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                        <!-- Loaded via JS -->
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Cargo</label>
                    <input type="text" name="cargo" class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Senha de Acesso</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-green-500 transition-all outline-none">
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 pt-6 border-t border-brand-slate-50">
                <button type="button" onclick="closeNewFuncionarioModal()" class="px-8 py-3 text-brand-slate-400 font-bold hover:text-brand-slate-600">Cancelar</button>
                <button type="submit" class="bg-sorrimed-green-500 text-white px-10 py-3 rounded-2xl font-bold hover:bg-sorrimed-green-600 shadow-lg shadow-sorrimed-green-100 transition-all">Salvar Funcionário</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Funcionario Modal -->
<div id="editFuncionarioModal" class="fixed inset-0 bg-brand-slate-900/60 backdrop-blur-sm hidden z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[2.5rem] p-10 max-w-4xl w-full mx-4 shadow-2xl overflow-y-auto max-h-[90vh] relative">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-sorrimed-blue-400 to-sorrimed-green-400"></div>
        
        <div class="flex justify-between items-center mb-8">
            <h3 class="text-3xl font-bold text-brand-slate-900">Editar Funcionário</h3>
            <button onclick="closeEditFuncionarioModal()" class="w-12 h-12 bg-brand-ice rounded-2xl flex items-center justify-center text-brand-slate-400 hover:text-brand-slate-600 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <form id="editFuncionarioForm" onsubmit="updateFuncionario(event)" class="space-y-6">
            <input type="hidden" name="id" id="edit_funcionario_id">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Nome Completo *</label>
                    <input type="text" name="nome" id="edit_funcionario_nome" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">CPF *</label>
                    <input type="text" name="cpf" id="edit_funcionario_cpf" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Empresa *</label>
                    <select name="empresa_id" id="edit_funcionario_empresa" required class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                        <!-- Loaded via JS -->
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Cargo</label>
                    <input type="text" name="cargo" id="edit_funcionario_cargo" class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-500 uppercase tracking-widest mb-2">Trocar Senha (Opcional)</label>
                    <input type="password" name="password" placeholder="Deixe em branco para manter" class="w-full px-4 py-3 bg-brand-ice border-transparent rounded-xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
                </div>
            </div>
            
            <div class="flex justify-end space-x-4 pt-6 border-t border-brand-slate-50">
                <button type="button" onclick="closeEditFuncionarioModal()" class="px-8 py-3 text-brand-slate-400 font-bold hover:text-brand-slate-600">Cancelar</button>
                <button type="submit" class="bg-sorrimed-blue-500 text-white px-10 py-3 rounded-2xl font-bold hover:bg-sorrimed-blue-600 shadow-lg shadow-sorrimed-blue-100 transition-all">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let funcionarios = [];
    let empresas = [];

    async function init() {
        await loadEmpresas();
        await loadFuncionarios();
    }

    async function loadEmpresas() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/empresas', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                empresas = data.data;
                const selects = ['new_empresa_select', 'edit_funcionario_empresa'];
                selects.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        el.innerHTML = '<option value="">Selecione uma empresa</option>' + 
                            empresas.map(e => `<option value="${e.id}">${e.nome_fantasia}</option>`).join('');
                    }
                });
            }
        } catch (error) { console.error('Erro ao carregar empresas:', error); }
    }

    async function loadFuncionarios() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/funcionarios', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                funcionarios = data.data.data || data.data;
                renderFuncionarios(funcionarios);
            }
        } catch (error) { console.error(error); }
    }
    
    function renderFuncionarios(list) {
        const container = document.getElementById('funcionariosList');
        container.innerHTML = list.map(f => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6">
                    <div class="font-bold text-brand-slate-900 group-hover:text-sorrimed-blue-600 transition-colors">${f.nome}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase tracking-widest font-black">${f.cargo || 'Colaborador'}</div>
                </td>
                <td class="py-6 px-6">
                    <div class="text-sm font-bold text-brand-slate-900">${f.cpf || '-'}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase tracking-widest">${f.classificacao || 'Geral'}</div>
                </td>
                <td class="py-6 px-6">
                    <span class="px-3 py-1 bg-brand-ice text-brand-slate-600 rounded-full text-[10px] font-bold uppercase tracking-wider">${f.empresa?.nome_fantasia || 'N/A'}</span>
                </td>
                <td class="py-6 px-6">
                     <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full ${f.status === 'ativo' ? 'bg-sorrimed-green-500' : 'bg-red-500'}"></span>
                        <span class="text-xs font-bold text-brand-slate-600 uppercase tracking-widest">${f.status}</span>
                    </div>
                </td>
                <td class="py-6 px-6">
                    <div class="flex space-x-2">
                        <button onclick="editFuncionario(${JSON.stringify(f).replace(/"/g, '&quot;')})" class="p-2 bg-sorrimed-blue-50 text-sorrimed-blue-500 rounded-xl hover:bg-sorrimed-blue-500 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
        document.getElementById('funcionariosCount').textContent = `${list.length} funcionários`;
    }

    function showNewFuncionarioModal() { document.getElementById('newFuncionarioModal').classList.remove('hidden'); }
    function closeNewFuncionarioModal() { document.getElementById('newFuncionarioModal').classList.add('hidden'); }
    
    async function createFuncionario(event) {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(event.target));
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/funcionarios', {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) {
                closeNewFuncionarioModal();
                loadFuncionarios();
                alert('Funcionário cadastrado com sucesso!');
            } else { alert('Erro: ' + (result.message || 'Falha no cadastro')); }
        } catch (error) { console.error(error); }
    }

    function editFuncionario(f) {
        document.getElementById('edit_funcionario_id').value = f.id;
        document.getElementById('edit_funcionario_nome').value = f.nome;
        document.getElementById('edit_funcionario_cpf').value = f.cpf;
        document.getElementById('edit_funcionario_empresa').value = f.empresa_id || '';
        document.getElementById('edit_funcionario_cargo').value = f.cargo || '';
        document.getElementById('editFuncionarioModal').classList.remove('hidden');
    }

    function closeEditFuncionarioModal() { document.getElementById('editFuncionarioModal').classList.add('hidden'); }

    async function updateFuncionario(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        const id = formData.get('id');
        const data = Object.fromEntries(formData);
        
        try {
            const token = localStorage.getItem('token');
            const response = await fetch(`/api/funcionarios/${id}`, {
                method: 'PUT',
                headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) {
                closeEditFuncionarioModal();
                loadFuncionarios();
                alert('Funcionário atualizado com sucesso!');
            } else { alert('Erro: ' + (result.message || 'Falha na atualização')); }
        } catch (error) { console.error(error); }
    }

    document.addEventListener('DOMContentLoaded', init);
</script>
@endpush
