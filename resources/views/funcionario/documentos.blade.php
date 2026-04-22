<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Documentos - Sorrimed</title>
    @vite(['resources/css/app.css'])
    <link rel="icon" href="/favicon.ico">
</head>
<body class="bg-brand-slate-900 font-sans text-white antialiased min-h-screen">
    <!-- Abstract Accents -->
    <div class="fixed top-0 right-0 -z-10 w-1/2 h-1/2 bg-sorrimed-green-500/10 blur-[120px]"></div>
    <div class="fixed bottom-0 left-0 -z-10 w-1/2 h-1/2 bg-sorrimed-blue-500/10 blur-[120px]"></div>

    <!-- Header -->
    <header class="w-full border-b border-white/10 bg-brand-slate-900/50 backdrop-blur-md sticky top-0 z-50">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="/images/logo.png" alt="Sorrimed Logo" class="h-8 w-auto brightness-0 invert">
                <div class="h-6 w-px bg-white/20"></div>
                <span class="text-brand-slate-400 font-medium">Portal do Colaborador</span>
            </div>
            <div class="flex items-center space-x-6">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold" id="employeeNameTop">Carregando...</p>
                    <p class="text-xs text-brand-slate-400 uppercase tracking-widest font-bold" id="employeeCompanyTop">---</p>
                </div>
                <button onclick="backToLanding()" class="p-2.5 bg-white/5 hover:bg-red-500 rounded-xl transition-all group">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4 4m4-4H3m6 4v1a3 3 0 003 3h7a3 3 0 003-3V7a3 3 0 00-3-3H7a3 3 0 00-3 3v4"></path></svg>
                </button>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12 max-w-5xl">
        <!-- Profile Section -->
        <section class="mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight">Meus Documentos</h2>
            <p class="text-brand-slate-400 text-lg mb-10">Acesse seus certificados, exames e históricos de saúde ocupacional.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white/5 border border-white/10 rounded-[2.5rem] p-8 flex items-center space-x-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-sorrimed-green-500 to-sorrimed-blue-500 rounded-3xl flex items-center justify-center text-3xl font-bold">
                        <span id="employeeInitial">S</span>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold" id="employeeFullName">-</h3>
                        <p class="text-brand-slate-400 font-medium" id="employeeCargo">-</p>
                        <p class="text-sm font-bold text-sorrimed-green-400 mt-1" id="employeeCPF">-</p>
                    </div>
                </div>
                
                <div class="bg-white/5 border border-white/10 rounded-[2.5rem] p-8 flex flex-col justify-center">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-brand-slate-400 font-bold uppercase text-xs tracking-widest">Total de Arquivos</span>
                        <span class="text-2xl font-bold" id="documentCountText">0</span>
                    </div>
                    <button onclick="downloadAllDocs()" class="btn-premium-green w-full text-center py-4 rounded-2xl">
                        Baixar Todos os Arquivos
                    </button>
                </div>
            </div>
        </section>

        <!-- Search & Filter -->
        <div class="flex flex-col md:flex-row gap-4 mb-10">
            <div class="relative flex-1">
                <input type="text" id="searchDocument" oninput="filterDocuments()" placeholder="Buscar por nome do documento..." class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:ring-2 focus:ring-sorrimed-green-500 transition-all">
                <svg class="w-6 h-6 text-brand-slate-500 absolute right-6 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <select id="filterCategory" onchange="filterDocuments()" class="bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:outline-none focus:ring-2 focus:ring-sorrimed-green-500 transition-all font-bold text-sm">
                <option value="" class="bg-brand-slate-900 border-none">Todas Categorias</option>
                <option value="exame" class="bg-brand-slate-900">Exames</option>
                <option value="atestado" class="bg-brand-slate-900">Atestados</option>
                <option value="certificado" class="bg-brand-slate-900">Certificados</option>
            </select>
        </div>

        <!-- Documents Grid -->
        <section id="documentsList" class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-fade-in-up md:delay-100">
            <!-- Loaded via JS -->
        </section>

        <div id="noDocuments" class="hidden text-center py-32 bg-white/5 border border-dashed border-white/10 rounded-[3rem]">
            <svg class="w-20 h-20 mx-auto mb-6 text-brand-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            <p class="text-xl font-bold text-brand-slate-400">Nenhum documento encontrado.</p>
        </div>
    </main>

    <footer class="py-12 border-t border-white/5 mt-20">
        <div class="container mx-auto px-6 text-center text-brand-slate-500 text-sm font-medium">
            © 2026 Sorrimed Medicina do Trabalho. Acesso seguro LGPD.
        </div>
    </footer>

    <script>
        let documents = [];
        let employee = null;

        async function init() {
            const dataStr = localStorage.getItem('employeeData');
            if (!dataStr) { window.location.href = '/'; return; }
            employee = JSON.parse(dataStr);
            
            renderProfile();
            await loadDocuments();
        }

        function renderProfile() {
            document.getElementById('employeeNameTop').textContent = employee.nome;
            document.getElementById('employeeCompanyTop').textContent = employee.empresa?.nome_fantasia || 'Acesso Direto';
            document.getElementById('employeeFullName').textContent = employee.nome;
            document.getElementById('employeeCargo').textContent = employee.cargo || 'Colaborador';
            document.getElementById('employeeCPF').textContent = employee.cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
            document.getElementById('employeeInitial').textContent = employee.nome.charAt(0);
        }

        async function loadDocuments() {
            try {
                const response = await fetch(`/api/public/funcionarios/${employee.cpf}/documentos?data_nascimento=${employee.data_nascimento}`);
                const data = await response.json();
                if (data.success) {
                    documents = data.data;
                    filterDocuments();
                }
            } catch (e) { console.error(e); }
        }

        function filterDocuments() {
            const search = document.getElementById('searchDocument').value.toLowerCase();
            const category = document.getElementById('filterCategory').value;
            
            const filtered = documents.filter(d => {
                const matchSearch = d.titulo.toLowerCase().includes(search);
                const matchCat = !category || d.categoria === category;
                return matchSearch && matchCat;
            });

            renderGrid(filtered);
            document.getElementById('documentCountText').textContent = filtered.length;
        }

        function renderGrid(list) {
            const container = document.getElementById('documentsList');
            if (list.length === 0) {
                container.innerHTML = '';
                document.getElementById('noDocuments').classList.remove('hidden');
                return;
            }
            document.getElementById('noDocuments').classList.add('hidden');
            container.innerHTML = list.map(d => `
                <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 group hover:bg-white/10 transition-all hover:-translate-y-1">
                    <div class="flex items-start justify-between mb-8">
                        <div class="w-14 h-14 bg-sorrimed-green-500/20 rounded-2xl flex items-center justify-center text-sorrimed-green-500">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <span class="px-3 py-1 bg-white/5 rounded-full text-[10px] uppercase font-bold tracking-widest text-brand-slate-400">
                            ${d.categoria_label}
                        </span>
                    </div>
                    <h4 class="text-xl font-bold mb-2">${d.titulo}</h4>
                    <p class="text-brand-slate-500 mb-8 text-sm line-clamp-2">${d.descricao || 'Nenhuma observação disponível para este arquivo.'}</p>
                    <div class="flex items-center justify-between pt-6 border-t border-white/5">
                        <div class="text-xs font-bold text-brand-slate-500 uppercase tracking-tighter">
                            Vencimento: ${d.data_validade ? new Date(d.data_validade).toLocaleDateString('pt-BR') : 'Indeterminado'}
                        </div>
                        <button onclick="downloadDoc(${d.id})" class="p-3 bg-sorrimed-green-500 text-white rounded-xl shadow-lg hover:shadow-sorrimed-green-500/50 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        async function downloadDoc(id) {
             const link = document.createElement('a');
             link.href = `/api/public/documentos/${id}/download`;
             link.download = '';
             document.body.appendChild(link);
             link.click();
             document.body.removeChild(link);
        }

        async function downloadAllDocs() {
            for (const d of documents) {
                await downloadDoc(d.id);
                await new Promise(r => setTimeout(r, 600));
            }
        }

        function backToLanding() {
            localStorage.clear();
            window.location.href = '/';
        }

        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>
