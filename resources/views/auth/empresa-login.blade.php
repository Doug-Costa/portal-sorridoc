<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acesso Empresa - Sorrimed</title>
    @vite(['resources/css/app.css'])
    <link rel="icon" href="/favicon.ico">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-brand-ice font-sans antialiased min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
    <!-- Abstract Background -->
    <div class="absolute top-0 right-0 -z-10 w-1/2 h-1/2 bg-gradient-to-l from-sorrimed-blue-50/50 to-transparent blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -z-10 w-1/2 h-1/2 bg-gradient-to-r from-sorrimed-green-50/50 to-transparent blur-3xl"></div>

    <div class="w-full max-w-md animate-fade-in-up">
        <div class="text-center mb-10">
            <a href="/">
                <img src="/images/logo.png" alt="Sorrimed Logo" class="h-12 w-auto mx-auto mb-6">
            </a>
            <h1 class="text-3xl font-bold text-brand-slate-900 leading-tight">Portal da Empresa</h1>
            <p class="text-brand-slate-500 mt-2 font-medium">Gestão ocupacional de alto desempenho.</p>
        </div>

        <div class="glass-card p-10 rounded-[2.5rem] shadow-2xl relative overflow-hidden" x-data="loginForm()">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-sorrimed-blue-500 to-sorrimed-green-500"></div>
            
            <form @submit.prevent="submit" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-brand-slate-700 mb-2">CNPJ ou E-mail</label>
                    <div class="relative">
                        <input type="text" x-model="cnpj" required class="input-premium pl-12" placeholder="00.000.000/0001-00">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-brand-slate-700 mb-2">Senha de Acesso</label>
                    <div class="relative">
                        <input type="password" x-model="password" required class="input-premium pl-12" placeholder="••••••••">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-brand-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                    </div>
                </div>

                <div x-show="error" x-text="error" class="p-4 bg-red-50 text-red-600 rounded-xl text-sm font-bold border border-red-100" style="display: none;"></div>

                <button type="submit" class="btn-premium-blue w-full group" :disabled="loading">
                    <span x-show="!loading" class="flex items-center justify-center">
                        Entrar no Portal
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </span>
                    <span x-show="loading">Validando...</span>
                </button>
            </form>
        </div>

        <p class="text-center mt-8 text-sm text-brand-slate-400 font-medium">
            Senha padrão sugerida: <code class="bg-brand-slate-100 px-1 rounded">sorrimed123</code>
        </p>
    </div>

    <script>
        function loginForm() {
            return {
                cnpj: '',
                password: '',
                loading: false,
                error: '',
                async submit() {
                    this.loading = true;
                    this.error = '';
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const response = await fetch('/empresa/login', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ cnpj: this.cnpj, password: this.password })
                        });
                        const data = await response.json();
                        if (data.success) {
                            localStorage.setItem('token', data.data.token);
                            localStorage.setItem('user_type', 'empresa');
                            window.location.href = '/empresa/dashboard';
                        } else {
                            this.error = data.message || 'Credenciais inválidas.';
                        }
                    } catch (e) {
                        this.error = 'Erro técnico. Tente novamente.';
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</body>
</html>
