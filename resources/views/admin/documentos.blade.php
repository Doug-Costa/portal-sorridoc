@extends('layouts.admin')

@section('title', 'Gestão de Documentos')
@section('page_title', 'Gestão de Documentos')
@section('page_subtitle', 'Repositório central de arquivos médicos e contratos.')

@section('top_bar_actions')
<button onclick="showUploadModal()" class="bg-sorrimed-green-500 text-white px-6 py-3 rounded-2xl hover:bg-sorrimed-green-600 transition-all duration-300 shadow-lg shadow-sorrimed-green-100 flex items-center space-x-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
    <span class="font-bold">Novo Upload</span>
</button>
@endsection

@section('content')
<!-- Search and Stats -->
<section class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
    <div class="lg:col-span-2 bg-white rounded-[2rem] p-6 shadow-premium border border-brand-slate-100 flex items-center gap-4">
        <div class="flex-1 relative">
            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="text" id="searchInput" placeholder="Buscar documentos por título ou funcionário..." 
                   onkeyup="searchDocumentos()" 
                   class="w-full pl-12 pr-4 py-3 bg-brand-ice border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-sorrimed-blue-500 transition-all outline-none">
        </div>
        <button onclick="showFilters()" class="p-3 bg-brand-slate-800 text-white rounded-2xl hover:bg-brand-slate-900 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
        </button>
    </div>
    
    <div class="bg-white rounded-[2rem] p-6 shadow-premium border border-brand-slate-100 flex items-center justify-between">
        <div>
            <p class="text-[10px] font-bold text-brand-slate-400 uppercase tracking-widest mb-1">Armazenamento</p>
            <h3 class="text-2xl font-bold text-brand-slate-900" id="tamanhoTotal">0 MB</h3>
        </div>
        <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
        </div>
    </div>
</section>

<!-- Detailed Stats -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="bg-white rounded-[2rem] p-8 shadow-premium border-b-4 border-sorrimed-blue-500">
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-wider mb-2">Total</p>
        <h3 class="text-4xl font-bold text-brand-slate-900" id="totalDocumentos">0</h3>
        <p class="text-xs text-brand-slate-400 mt-2 font-medium italic">Arquivos na nuvem</p>
    </div>
    <div class="bg-white rounded-[2rem] p-8 shadow-premium border-b-4 border-orange-500">
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-wider mb-2">Vencendo</p>
        <h3 class="text-4xl font-bold text-orange-600" id="documentosVencendo">0</h3>
        <p class="text-xs text-brand-slate-400 mt-2 font-medium italic">Próximos 30 dias</p>
    </div>
    <div class="bg-white rounded-[2rem] p-8 shadow-premium border-b-4 border-red-500">
        <p class="text-sm font-bold text-brand-slate-400 uppercase tracking-wider mb-2">Expirados</p>
        <h3 class="text-4xl font-bold text-red-600" id="documentosVencidos">0</h3>
        <p class="text-xs text-brand-slate-400 mt-2 font-medium italic">Ação imediata necessária</p>
    </div>
</section>

<!-- List Table -->
<section class="bg-white rounded-[2.5rem] p-8 shadow-premium border border-brand-slate-100 animate-fade-in-up">
    <div class="flex justify-between items-center mb-10">
        <h3 class="text-2xl font-bold text-brand-slate-900">Listagem de Documentos</h3>
        <span class="px-4 py-2 bg-brand-ice rounded-full text-sm font-bold text-brand-slate-600" id="documentosCount">0 encontrados</span>
    </div>
    
    <div class="overflow-x-auto rounded-2xl">
        <table class="w-full">
            <thead>
                <tr class="bg-brand-ice/50 text-left">
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Arquivo</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Dono / Empresa</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Categoria</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Validade</th>
                    <th class="py-5 px-6 font-bold text-brand-slate-400 uppercase text-xs tracking-widest">Ações</th>
                </tr>
            </thead>
            <tbody id="documentosList" class="divide-y divide-brand-slate-50">
                <!-- Loaded via JS -->
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let documentos = [];
    async function loadDocumentos() {
        try {
            const token = localStorage.getItem('token');
            const response = await fetch('/api/documentos', {
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (data.success) {
                documentos = data.data; renderDocumentos(); updateStatistics();
            }
        } catch (error) { console.error(error); }
    }
    
    function renderDocumentos() {
        const container = document.getElementById('documentosList');
        container.innerHTML = documentos.map(doc => `
            <tr class="hover:bg-brand-ice/30 transition-all group">
                <td class="py-6 px-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-brand-ice rounded-xl flex items-center justify-center text-brand-slate-400 group-hover:bg-sorrimed-blue-500 group-hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-brand-slate-900">${doc.titulo}</div>
                            <div class="text-[10px] text-brand-slate-400 uppercase font-black tracking-widest">${formatFileSize(doc.arquivo_tamanho)}</div>
                        </div>
                    </div>
                </td>
                <td class="py-6 px-6">
                    <div class="text-sm font-bold text-brand-slate-900">${doc.funcionario?.nome || 'Manual'}</div>
                    <div class="text-[10px] text-brand-slate-400 uppercase tracking-widest">${doc.empresa?.nome_fantasia || '-'}</div>
                </td>
                <td class="py-6 px-6">
                    <span class="px-3 py-1 bg-brand-ice text-brand-slate-600 rounded-full text-[10px] font-bold uppercase tracking-wider">${doc.categoria}</span>
                </td>
                <td class="py-6 px-6">
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full ${getValidityDotClass(doc)}"></span>
                        <span class="text-xs font-bold text-brand-slate-600">${doc.data_validade ? formatDate(doc.data_validade) : 'N/A'}</span>
                    </div>
                </td>
                <td class="py-6 px-6">
                    <button onclick="downloadDocumento(${doc.id})" class="p-2 bg-brand-ice text-brand-slate-400 rounded-xl hover:bg-sorrimed-blue-500 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </button>
                </td>
            </tr>
        `).join('');
    }
    
    function updateStatistics() {
        const total = documentos.length;
        document.getElementById('totalDocumentos').textContent = total;
        document.getElementById('documentosCount').textContent = `${total} documentos encontrados`;
    }

    function getValidityDotClass(doc) {
        if (!doc.data_validade) return 'bg-brand-slate-200';
        const days = Math.ceil((new Date(doc.data_validade) - new Date()) / 86400000);
        if (days < 0) return 'bg-red-500';
        if (days <= 30) return 'bg-orange-500';
        return 'bg-sorrimed-green-500';
    }
    
    function formatDate(s) { return new Date(s).toLocaleDateString('pt-BR'); }
    function formatFileSize(b) { return b ? (b / 1024 / 1024).toFixed(1) + ' MB' : '0 MB'; }

    document.addEventListener('DOMContentLoaded', loadDocumentos);
</script>
@endpush
