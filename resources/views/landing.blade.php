<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Sorrimed - Gestão de Documentos Médicos</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css'])
    <link rel="icon" href="/favicon.ico">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-brand-slate-50 font-sans text-brand-slate-900 antialiased overflow-x-hidden" x-data="portalAccess()">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-brand-slate-100">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="/images/logo.png" alt="Sorrimed Logo" class="h-10 w-auto">
                    <div class="h-6 w-px bg-brand-slate-200 hidden md:block"></div>
                    <span class="text-brand-slate-500 font-medium hidden md:block">Portal de Documentação</span>
                </div>
                <div class="flex items-center space-x-6">
                    <button @click="openLogin('admin')" class="text-sm font-semibold text-brand-slate-600 hover:text-sorrimed-green-600 transition-colors">Admin</button>
                    <button @click="openLogin('empresa')" class="text-sm font-semibold text-brand-slate-600 hover:text-sorrimed-blue-600 transition-colors">Empresa</button>
                    <button @click="openLogin('funcionario')" class="bg-sorrimed-green-500 text-white px-5 py-2.5 rounded-xl font-semibold shadow-premium hover:shadow-premium-hover transition-all duration-300">Meu Acesso</button>
                </div>
            </div>
        </div>
    </header>

    <main class="pt-32 pb-20 relative">
        <div class="absolute top-0 right-0 -z-10 w-1/3 h-1/2 bg-gradient-to-l from-sorrimed-green-50/50 to-transparent blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -z-10 w-1/4 h-1/3 bg-gradient-to-r from-sorrimed-blue-50/50 to-transparent blur-3xl"></div>

        <div class="container mx-auto px-6">
            <div class="max-w-5xl mx-auto text-center mb-20 animate-fade-in-up">
                <span class="inline-block px-4 py-1.5 mb-6 text-sm font-bold tracking-wider text-sorrimed-green-600 uppercase bg-sorrimed-green-50 rounded-full">
                    Sistema Integrado de Saúde Ocupacional
                </span>
                <h1 class="text-5xl md:text-6xl font-bold text-brand-slate-900 mb-8 leading-tight">
                    Gestão Inteligente de <span class="text-transparent bg-clip-text bg-gradient-to-r from-sorrimed-green-600 to-sorrimed-blue-500">Documentos Médicos</span>
                </h1>
                <p class="text-xl text-brand-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Segurança, agilidade e conformidade total para sua empresa e seus colaboradores. 
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="#acesso" class="btn-premium-green min-w-[200px]">Entrar no Portal</a>
                </div>
            </div>

            <!-- Access Cards -->
            <section id="acesso" class="grid md:grid-cols-3 gap-8 mb-24 relative">
                <div class="glass-card p-10 rounded-[2.5rem] group hover:-translate-y-2 transition-all duration-500">
                    <div class="w-16 h-16 bg-sorrimed-green-50 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-sorrimed-green-500 group-hover:text-white transition-all">
                        <svg class="w-8 h-8 text-sorrimed-green-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-slate-900 mb-4">Administrador</h3>
                    <p class="text-brand-slate-500 mb-8">Gestão central de empresas e auditoria.</p>
                    <button @click="openLogin('admin')" class="w-full text-sorrimed-green-600 font-bold flex items-center justify-between">
                        Acessar Área 
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                <div class="glass-card p-10 rounded-[2.5rem] group hover:-translate-y-2 transition-all duration-500">
                    <div class="w-16 h-16 bg-sorrimed-blue-50 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-sorrimed-blue-500 group-hover:text-white transition-all">
                        <svg class="w-8 h-8 text-sorrimed-blue-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-slate-900 mb-4">Empresa</h3>
                    <p class="text-brand-slate-500 mb-8">Monitore a saúde do seu time e baixe documentos.</p>
                    <button @click="openLogin('empresa')" class="w-full text-sorrimed-blue-600 font-bold flex items-center justify-between">
                        Acessar Portal
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                <div class="bg-brand-slate-900 p-10 rounded-[2.5rem] group hover:-translate-y-2 transition-all duration-500">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-sorrimed-green-500 transition-all">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Funcionário</h3>
                    <p class="text-brand-slate-400 mb-8">Acesse seus ASOs e resultados com segurança.</p>
                    <button @click="openLogin('funcionario')" class="w-full text-white font-bold flex items-center justify-between">
                        Meus Documentos
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Modals Layer -->
    <div x-show="modalOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="fixed inset-0 z-[60] flex items-center justify-center p-6 bg-brand-slate-900/60 backdrop-blur-md"
         style="display: none;">
        
        <!-- Login Modal (Admin/Empresa) -->
        <div x-show="activeType === 'admin' || activeType === 'empresa'"
             @click.away="closeModal()"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md p-10 relative overflow-hidden">
            
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-brand-slate-900" x-text="activeType === 'admin' ? 'Acesso Administrativo' : 'Portal da Empresa'"></h2>
                    <p class="text-brand-slate-500 text-sm mt-1">Identifique-se para continuar.</p>
                </div>
                <button @click="closeModal()" class="p-2 hover:bg-brand-slate-50 rounded-full">
                    <svg class="w-6 h-6 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="handleLogin()" class="space-y-6">
                <template x-if="activeType === 'admin'">
                    <div>
                        <label class="block text-sm font-bold text-brand-slate-700 mb-2">E-mail</label>
                        <input type="email" x-model="formData.email" required class="input-premium" placeholder="admin@sorrimed.com.br">
                    </div>
                </template>
                <template x-if="activeType === 'empresa'">
                    <div>
                        <label class="block text-sm font-bold text-brand-slate-700 mb-2">CNPJ ou E-mail</label>
                        <input type="text" x-model="formData.cnpj" required class="input-premium" placeholder="00.000.000/0001-00">
                    </div>
                </template>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-700 mb-2">Senha</label>
                    <input type="password" x-model="formData.password" required class="input-premium" placeholder="••••••••">
                </div>

                <div x-show="errorMessage" x-text="errorMessage" class="p-4 bg-red-50 text-red-600 rounded-xl text-sm font-bold"></div>

                <button type="submit" class="btn-premium-green w-full" :disabled="loading">
                    <span x-show="!loading">Entrar no Sistema</span>
                    <span x-show="loading">Autenticando...</span>
                </button>
            </form>
        </div>

        <!-- Funcionario Modal -->
        <div x-show="activeType === 'funcionario'"
             @click.away="closeModal()"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md p-10">
            
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-brand-slate-900">Meus Documentos</h2>
                    <p class="text-brand-slate-500 text-sm mt-1">Acesso exclusivo para colaboradores.</p>
                </div>
                <button @click="closeModal()" class="p-2 hover:bg-brand-slate-50 rounded-full">
                    <svg class="w-6 h-6 text-brand-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="handleFuncionarioAccess()" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-brand-slate-700 mb-2">CPF</label>
                    <input type="text" x-model="formData.cpf" @input="formatCPF" required class="input-premium" placeholder="000.000.000-00">
                </div>
                <div>
                    <label class="block text-sm font-bold text-brand-slate-700 mb-2">Data de Nascimento</label>
                    <input type="date" x-model="formData.data_nascimento" required class="input-premium">
                </div>

                <div x-show="errorMessage" x-text="errorMessage" class="p-4 bg-red-50 text-red-600 rounded-xl text-sm font-bold"></div>

                <button type="submit" class="btn-premium-blue w-full" :disabled="loading">
                    <span x-show="!loading">Acessar Documentos</span>
                    <span x-show="loading">Buscando...</span>
                </button>
            </form>
        </div>
    </div>

    <script>
        function portalAccess() {
            return {
                modalOpen: false,
                activeType: '',
                loading: false,
                errorMessage: '',
                formData: {
                    email: '',
                    cnpj: '',
                    password: '',
                    cpf: '',
                    data_nascimento: ''
                },
                openLogin(type) {
                    this.activeType = type;
                    this.modalOpen = true;
                    this.errorMessage = '';
                    document.body.style.overflow = 'hidden';
                },
                closeModal() {
                    this.modalOpen = false;
                    document.body.style.overflow = 'auto';
                },
                formatCPF(e) {
                    let v = e.target.value.replace(/\D/g, '');
                    if (v.length > 11) v = v.slice(0, 11);
                    if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, "$1.$2.$3-$4");
                    else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, "$1.$2.$3");
                    else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, "$1.$2");
                    this.formData.cpf = v;
                },
                async handleLogin() {
                    this.loading = true;
                    this.errorMessage = '';
                    
                    const endpoint = this.activeType === 'admin' ? '/login' : '/empresa/login';
                    const payload = this.activeType === 'admin' 
                        ? { email: this.formData.email, password: this.formData.password }
                        : { cnpj: this.formData.cnpj, password: this.formData.password };

                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch(endpoint, {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify(payload)
                        });
                        const data = await response.json();
                        
                        if (data.success) {
                            localStorage.setItem('token', data.data.token);
                            localStorage.setItem('user_type', this.activeType);
                            localStorage.setItem('user_data', JSON.stringify(data.data[this.activeType]));
                            window.location.href = this.activeType === 'admin' ? '/admin/dashboard' : '/empresa/dashboard';
                        } else {
                            this.errorMessage = data.message || 'Credenciais inválidas.';
                        }
                    } catch (err) {
                        this.errorMessage = 'Erro de conexão. Tente novamente.';
                    } finally { this.loading = false; }
                },
                async handleFuncionarioAccess() {
                    this.loading = true;
                    this.errorMessage = '';
                    const cpf = this.formData.cpf.replace(/\D/g, '');

                    try {
                        const response = await fetch(`/api/public/funcionarios/${cpf}/documentos?data_nascimento=${this.formData.data_nascimento}`);
                        const data = await response.json();
                        if (data.success) {
                            localStorage.setItem('employeeData', JSON.stringify(data.data[0]?.funcionario || data.data));
                            window.location.href = '/funcionario/documentos';
                        } else {
                            this.errorMessage = data.message || 'Funcionário não encontrado.';
                        }
                    } catch (err) {
                        this.errorMessage = 'Erro de conexão.';
                    } finally { this.loading = false; }
                }
            }
        }
    </script>
</body>
</html>
