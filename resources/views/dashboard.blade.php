<!DOCTYPE html>
<html lang="id" x-data="dashboard()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <title>NusaQuest | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    @vite(['resources/css/app.css','resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #334155; }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-300 antialiased overflow-hidden h-screen flex">

    <div x-show="isLogoutModalOpen" style="display: none;" class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="isLogoutModalOpen" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="isLogoutModalOpen" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     @click.away="isLogoutModalOpen = false"
                     class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-slate-200 dark:border-slate-800">
                    
                    <div class="p-6 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
                            <svg class="h-8 w-8 text-red-600 dark:text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Ingin Keluar?</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Sesi Anda akan diakhiri. Pastikan semua progres kuis sudah tersimpan.
                        </p>
                    </div>
                    
                    <div class="bg-slate-50 dark:bg-slate-800/50 px-6 py-4 flex flex-row-reverse gap-3">
                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full inline-flex justify-center rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition sm:w-auto">
                                Ya, Keluar
                            </button>
                        </form>
                        <button type="button" @click="isLogoutModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-xl bg-white dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-slate-900 dark:text-slate-300 shadow-sm ring-1 ring-inset ring-slate-300 dark:ring-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition sm:mt-0 sm:w-auto">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="isMobileMenuOpen" @click="isMobileMenuOpen = false" class="fixed inset-0 bg-slate-900/80 z-40 md:hidden glass" x-cloak></div>

    <aside :class="isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
        class="fixed md:static inset-y-0 left-0 z-50 w-72 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 transition-transform duration-300 ease-in-out flex flex-col shadow-2xl md:shadow-none h-full">

        <div class="h-20 flex items-center px-8 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-cyan-500 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-emerald-500/20">NQ</div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 dark:text-white">
                    Nusa<span class="text-emerald-500">Quest</span>
                </h1>
            </div>
            <button @click="isMobileMenuOpen = false" class="md:hidden ml-auto text-slate-500 hover:text-slate-800 dark:hover:text-white">✕</button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
            <template x-for="item in menus" :key="item.page">
                <button @click="setPage(item.page)"
                    :class="activePage === item.page ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-l-4 border-emerald-500 shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-white border-l-4 border-transparent'"
                    class="w-full flex items-center gap-4 px-4 py-3.5 rounded-r-xl transition-all duration-200 group relative overflow-hidden">
                    <span x-text="item.icon" class="text-xl group-hover:scale-110 transition-transform duration-200"></span>
                    <span x-text="item.label" class="font-semibold text-sm tracking-wide"></span>
                    <div x-show="activePage === item.page" class="absolute right-4 w-2 h-2 rounded-full bg-emerald-500 shadow-emerald-500/50 shadow-[0_0_10px]"></div>
                </button>
            </template>
        </nav>

        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            <button @click="isLogoutModalOpen = true" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 text-slate-500 dark:text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-all duration-200 group">
                <div class="p-2 bg-slate-100 dark:bg-slate-800 rounded-lg group-hover:bg-red-100 dark:group-hover:bg-red-900/30 transition-colors">🚪</div>
                <div class="text-left">
                    <p class="text-xs font-bold uppercase tracking-wider">Sesi Anda Aktif</p>
                    <p class="font-semibold text-sm">Keluar</p>
                </div>
            </button>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full relative overflow-hidden">
        
        <header class="h-20 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-6 z-30 sticky top-0">
            <div class="flex items-center gap-4">
                <button @click="isMobileMenuOpen = true" class="md:hidden p-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">☰</button>
                <div>
                    <h2 class="text-xl font-bold text-slate-800 dark:text-white capitalize" x-text="activePage"></h2>
                    <p class="text-xs text-slate-500 hidden md:block">Selamat datang kembali, Petualang!</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button @click="toggleDark" class="relative overflow-hidden w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-xl hover:scale-105 transition shadow-sm border border-slate-200 dark:border-slate-700">
                    <span x-show="!darkMode">🌞</span>
                    <span x-show="darkMode">🌙</span>
                </button>

                <div class="relative" x-data="{ isProfileDropdownOpen: false }">
                    
                    <button @click="isProfileDropdownOpen = !isProfileDropdownOpen" 
                            class="h-10 w-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 p-[2px] cursor-pointer hover:shadow-lg transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-slate-900">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0f172a&color=fff" class="rounded-full w-full h-full object-cover border-2 border-white dark:border-slate-900">
                    </button>

                    <div x-show="isProfileDropdownOpen" 
                         @click.away="isProfileDropdownOpen = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                         class="absolute right-0 mt-3 w-64 origin-top-right rounded-2xl bg-white dark:bg-slate-800 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none border border-slate-100 dark:border-slate-700 z-50 divide-y divide-slate-100 dark:divide-slate-700" x-cloak>
                        
                        <div class="px-4 py-4 text-center bg-slate-50/50 dark:bg-slate-800/50">
                            <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate mb-2">{{ Auth::user()->email }}</p>
                            <span class="inline-flex items-center rounded-full bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 text-xs font-bold text-emerald-700 dark:text-emerald-400 ring-1 ring-inset ring-emerald-600/20">
                                ⚡ {{ Auth::user()->xp ?? 0 }} XP
                            </span>
                        </div>

                        <div class="py-1">
                            <a href="#" @click.prevent="setPage('profile'); isProfileDropdownOpen = false" 
                               class="group flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                                <span class="mr-3 text-lg">👤</span> Profil
                            </a>
                            <a href="#" @click.prevent="setPage('leaderboard'); isProfileDropdownOpen = false" 
                               class="group flex items-center px-4 py-3 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                                <span class="mr-3 text-lg">🏆</span> Cek Peringkat
                            </a>
                        </div>

                        <div class="py-1">
                            <button @click="isLogoutModalOpen = true; isProfileDropdownOpen = false" 
                                    class="w-full group flex items-center px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                                <span class="mr-3 text-lg">🚪</span> Keluar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto custom-scrollbar p-4 md:p-8 bg-slate-50 dark:bg-slate-950 relative">
            <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-emerald-500/5 to-transparent pointer-events-none"></div>
            <div class="max-w-7xl mx-auto relative z-10">
                
                <div x-show="activePage === 'quiz'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    @include('dashboard.quiz')
                </div>

                <div x-show="activePage === 'learn'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    @include('dashboard.learn')
                </div>

                <div x-show="activePage === 'profile'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                    @include('dashboard.profile')
                </div>

                <div x-show="activePage === 'leaderboard'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    @include('dashboard.leaderboard')
                </div>

                <div x-show="activePage === 'create'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                    @include('dashboard.create')
                </div>

            </div>
        </main>
    </div>

    <script>
        function dashboard() {
            return {
                /* STATE */
                activePage: 'quiz',
                darkMode: false,
                isMobileMenuOpen: false,
                isLogoutModalOpen: false, // State untuk modal logout global

                quiz: {
                    categories: [],
                    selectedCategory: null,
                    selectedQuizId: null,
                },

                menus: [
                    { page: 'quiz', label: 'Arena Quiz', icon: '⚔️' },
                    { page: 'learn', label: 'Pustaka Belajar', icon: '📚' },
                    { page: 'leaderboard', label: 'Papan Juara', icon: '🏆' },
                    { page: 'create', label: 'Buat Tantangan', icon: '✨' },
                    // { page: 'profile', label: 'Profil Saya', icon: '👤' },
                ],

                async init() {
                    if (localStorage.getItem('darkMode') === 'true' || 
                       (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        this.darkMode = true;
                        document.documentElement.classList.add('dark');
                    } else {
                        this.darkMode = false;
                        document.documentElement.classList.remove('dark');
                    }

                    try {
                        this.quiz.categories = [
                            {id: 1, name: 'Matematika', slug: 'math'}, 
                            {id: 2, name: 'Sejarah', slug: 'history'}
                        ];
                    } catch (e) { console.error('Error load', e); }
                },

                setPage(page) {
                    this.activePage = page;
                    this.isMobileMenuOpen = false;
                },

                toggleDark() {
                    this.darkMode = !this.darkMode;
                    if(this.darkMode) {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('darkMode', 'true');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('darkMode', 'false');
                    }
                },

                selectCategory(cat) {
                    this.quiz.selectedCategory = cat.slug;
                    this.quiz.selectedQuizId = cat.id;
                },

                startQuiz() {
                    if (!this.quiz.selectedQuizId) return;
                    window.location.href = `/quiz/${this.quiz.selectedQuizId}`;
                },
            }
        }
    </script>
</body>
</html>