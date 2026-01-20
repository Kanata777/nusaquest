<div x-show="activePage === 'profile'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 -translate-x-5"
    x-transition:enter-end="opacity-100 translate-x-0"
    class="space-y-6">

    {{-- HEADER: PROFILE HERO --}}
    <div class="relative bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        {{-- Background Decoration --}}
        <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center md:items-start gap-6">

            {{-- Avatar Section --}}
            <div class="relative group">
                <div class="w-28 h-28 md:w-32 md:h-32 rounded-full border-4 border-white dark:border-slate-700 shadow-xl overflow-hidden bg-slate-100">
                    {{-- Menggunakan UI Avatars berdasarkan nama user --}}
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff&size=256"
                        alt="Avatar" class="w-full h-full object-cover">
                </div>
                {{-- Edit Avatar Button (Visual Only) --}}
                <button class="absolute bottom-0 right-0 bg-slate-800 text-white p-2 rounded-full shadow-lg hover:scale-110 transition border-2 border-white dark:border-slate-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    </svg>
                </button>
            </div>

            {{-- User Info & Level --}}
            <div class="flex-1 text-center md:text-left space-y-2">
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-800 dark:text-white">{{ $user->name }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">@ {{ strtolower(str_replace(' ', '', $user->name)) }}</p>
                </div>

                {{-- Level Bar --}}
                <div class="flex items-center justify-center md:justify-start gap-4 mt-2">
                    <div class="px-3 py-1 bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300 rounded-lg text-xs font-bold uppercase tracking-wider">
                        Level {{ floor($user->xp / 1000) + 1 }}
                    </div>
                    <div class="px-3 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300 rounded-lg text-xs font-bold uppercase tracking-wider">
                        Novice Explorer
                    </div>
                </div>

                {{-- XP Progress --}}
                <div class="w-full max-w-md mt-4">
                    <div class="flex justify-between text-xs font-bold text-slate-500 mb-1">
                        <span>EXP</span>
                        <span>{{ $user->xp }} / {{ (floor($user->xp / 1000) + 1) * 1000 }}</span>
                    </div>
                    <div class="w-full h-3 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                        {{-- Logika Progress Bar XP --}}
                        <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-500"
                            style="width: {{ ($user->xp % 1000) / 10 }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="grid grid-cols-2 gap-3 w-full md:w-auto">
                <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-2xl border border-slate-100 dark:border-slate-700 text-center">
                    <span class="block text-2xl">🔥</span>
                    {{-- GANTI ANGKA 12 DENGAN VARIABLE --}}
                    <span class="block text-lg font-black text-slate-800 dark:text-white">
                        {{ $user->streak }}
                    </span>
                    <span class="block text-xs text-slate-500 uppercase font-bold">Streak</span>
                </div>

                <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-2xl border border-slate-100 dark:border-slate-700 text-center">
                    <span class="block text-2xl">🏆</span>
                    {{-- GANTI ANGKA #12 DENGAN VARIABLE --}}
                    <span class="block text-lg font-black text-slate-800 dark:text-white">
                        #{{ $rank ?? '-' }}
                    </span>
                    <span class="block text-xs text-slate-500 uppercase font-bold">Rank</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT COLUMN: BADGES & ACHIEVEMENTS --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Badges Collection --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <span>🎖️</span> Koleksi Lencana
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    {{-- Badge JATENG (Active if progress > 50%) --}}
                    <div class="flex flex-col items-center gap-2 p-3 rounded-xl {{ $jatengProgress >= 50 ? 'bg-amber-50 border-amber-200' : 'bg-slate-50 border-slate-200 opacity-50 grayscale' }} border border-dashed">
                        <div class="text-4xl">👑</div>
                        <span class="text-xs font-bold text-center {{ $jatengProgress >= 50 ? 'text-amber-700' : 'text-slate-400' }}">Kesatria Jawa</span>
                    </div>

                    {{-- Badge JABAR --}}
                    <div class="flex flex-col items-center gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 border-dashed opacity-50 grayscale">
                        <div class="text-4xl">🍃</div>
                        <span class="text-xs font-bold text-center text-slate-400">Penjaga Sunda</span>
                    </div>

                    {{-- Badge JATIM --}}
                    <div class="flex flex-col items-center gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 border-dashed opacity-50 grayscale">
                        <div class="text-4xl">🔥</div>
                        <span class="text-xs font-bold text-center text-slate-400">Pendekar Wetan</span>
                    </div>

                    {{-- Badge 1000 XP --}}
                    <div class="flex flex-col items-center gap-2 p-3 rounded-xl {{ $user->xp >= 1000 ? 'bg-indigo-50 border-indigo-200' : 'bg-slate-50 border-slate-200 opacity-50 grayscale' }} border border-dashed">
                        <div class="text-4xl">💎</div>
                        <span class="text-xs font-bold text-center {{ $user->xp >= 1000 ? 'text-indigo-700' : 'text-slate-400' }}">Sultan XP</span>
                    </div>
                </div>
            </div>

            {{-- Recent Activity (Placeholder) --}}
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <span>📜</span> Riwayat Aktivitas
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 mt-2 rounded-full bg-emerald-500"></div>
                        <div>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Menyelesaikan Materi "Gudeg Jogja"</p>
                            <p class="text-xs text-slate-500">Baru saja</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 opacity-60">
                        <div class="w-2 h-2 mt-2 rounded-full bg-slate-300"></div>
                        <div>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Login Harian</p>
                            <p class="text-xs text-slate-500">Kemarin</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN: EDIT PROFILE FORM --}}
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-sm border border-slate-200 dark:border-slate-700 sticky top-4">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <span>⚙️</span> Pengaturan Akun
                </h3>

                <form method="POST" action="{{ route('dashboard.profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Input Name --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1 ml-1">Nama Lengkap</label>
                        <input name="name"
                            type="text"
                            value="{{ $user->name }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition font-semibold text-slate-700 dark:text-white">
                    </div>

                    {{-- Input Email --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1 ml-1">Alamat Email</label>
                        <input name="email"
                            type="email"
                            value="{{ $user->email }}"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition font-semibold text-slate-700 dark:text-white">
                    </div>

                    {{-- Password Change (Visual Only for now) --}}
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1 ml-1">Ganti Password (Opsional)</label>
                        <input type="password" placeholder="Password Baru..." class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-emerald-500 outline-none transition mb-2">
                    </div>

                    <button type="submit"
                        class="w-full bg-slate-900 hover:bg-emerald-600 dark:bg-white dark:hover:bg-emerald-400 dark:text-slate-900 text-white font-bold py-3 rounded-xl transition shadow-lg flex items-center justify-center gap-2 group">
                        <span>Simpan Perubahan</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700 text-center">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 text-sm font-bold hover:underline">Keluar dari Akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>