<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Empresa') - Sorrimed</title>
    @vite(['resources/css/app.css'])
    <link rel="icon" href="/favicon.ico">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="bg-brand-ice font-sans text-brand-slate-900 antialiased min-h-screen flex" x-data="{ sidebarOpen: false }">
    
    <!-- Sidebar -->
    <aside class="glass-sidebar w-64 fixed inset-y-0 left-0 z-50 flex flex-col transition-all duration-300 transform lg:translate-x-0" 
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" id="sideMenu">
        <div class="px-8 py-10 flex flex-col h-full">
            <div class="flex items-center space-x-3 mb-12">
                <img src="/images/logo.png" alt="Sorrimed Logo" class="h-8 w-auto brightness-0 invert">
            </div>

            <nav class="flex-1">
                <ul class="space-y-2">
                    @php
                        $navItems = [
                            ['url' => '/empresa/dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                            ['url' => '/empresa/funcionarios', 'label' => 'Funcionários', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                            ['url' => '/empresa/documentos', 'label' => 'Documentos', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                            ['url' => '/empresa/chamados', 'label' => 'Suporte', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
                        ];
                        $currentPath = request()->getPathInfo();
                    @endphp

                    @foreach($navItems as $item)
                    <li>
                        <a href="{{ $item['url'] }}" 
                           class="flex items-center space-x-3 px-4 py-3 rounded-2xl transition-all duration-300 {{ str_starts_with($currentPath, $item['url']) ? 'bg-sorrimed-blue-500 text-white font-semibold shadow-lg shadow-sorrimed-blue-200' : 'text-brand-slate-400 hover:text-white hover:bg-white/5' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path></svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </nav>

            <div class="pt-10 border-t border-white/5">
                <button onclick="logout()" class="flex items-center space-x-3 px-4 py-3 w-full rounded-2xl text-red-400 hover:bg-red-500/10 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4 4m4-4H3m6 4v1a3 3 0 003 3h7a3 3 0 003-3V7a3 3 0 00-3-3H7a3 3 0 00-3-3V4"></path></svg>
                    <span class="font-semibold">Sair</span>
                </button>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 lg:ml-64 p-6 lg:p-10 transition-all duration-300">
        <!-- Top Bar -->
        <header class="flex items-center justify-between mb-12">
            <div class="flex items-center space-x-4">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 bg-white rounded-xl shadow-premium">
                    <svg class="w-6 h-6 text-brand-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div>
                    <h2 class="text-3xl font-bold text-brand-slate-900">@yield('page_title', 'Olá, Parceiro')</h2>
                    <p class="text-brand-slate-500 font-medium">@yield('page_subtitle', 'Gerencie a saúde ocupacional da sua empresa.')</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                @yield('top_bar_actions')
                <div class="h-12 w-12 bg-white rounded-2xl shadow-premium flex items-center justify-center relative cursor-pointer group hover:bg-brand-ice transition-all">
                    <svg class="w-6 h-6 text-brand-slate-400 group-hover:text-sorrimed-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span class="absolute top-3 right-3 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-brand-slate-900/60 backdrop-blur-sm z-40 lg:hidden">
    </div>

    @vite(['resources/js/app.js'])
    @stack('scripts')
    
    <script>
        async function logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/';
        }
    </script>
</body>
</html>
