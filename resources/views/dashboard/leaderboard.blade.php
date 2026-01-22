{{--
    NUSA-QUEST: ARENA OF CHAMPIONS (FIXED UI SPACING)
--}}

<div x-data="{ 
    activePage: 'leaderboard',
    timeFilter: 'weekly', // weekly | all_time
    
    // State Modal Inspect
    showInspect: false,
    rivalName: '',
    rivalAvatar: '',
    rivalXp: 0,
    rivalStreak: 0,
    rivalRank: 0,

    inspectUser(name, avatar, xp, streak, rank) {
        this.rivalName = name;
        this.rivalAvatar = avatar;
        this.rivalXp = xp;
        this.rivalStreak = streak;
        this.rivalRank = rank;
        this.showInspect = true;
    }
}" x-show="activePage === 'leaderboard'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    class="space-y-6 pb-24">

    {{-- HEADER & FILTER --}}
    {{-- Fix: Ditambahkan 'relative z-30' agar tombol tetap di atas layer podium --}}
    <div class="flex flex-col items-center gap-4 relative z-30">
        <div class="text-center">
            <h2 class="text-3xl font-black text-slate-800 dark:text-white uppercase tracking-widest flex items-center justify-center gap-2">
                <span class="text-4xl">⚔️</span> Arena Juara
            </h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Rebut tahta tertinggi di Nusantara!</p>
        </div>

        {{-- Time Filter Tabs --}}
        <div class="bg-slate-200 dark:bg-slate-800 p-1 rounded-xl flex gap-1 shadow-inner">
            <button @click="timeFilter = 'weekly'"
                :class="timeFilter === 'weekly' ? 'bg-white dark:bg-slate-600 text-slate-800 dark:text-white shadow-sm' : 'text-slate-500 hover:text-slate-700 dark:text-slate-400'"
                class="px-6 py-2 rounded-lg text-sm font-bold transition-all">
                Minggu Ini
            </button>
            <button @click="timeFilter = 'all_time'"
                :class="timeFilter === 'all_time' ? 'bg-white dark:bg-slate-600 text-slate-800 dark:text-white shadow-sm' : 'text-slate-500 hover:text-slate-700 dark:text-slate-400'"
                class="px-6 py-2 rounded-lg text-sm font-bold transition-all">
                Semua Waktu
            </button>
        </div>
    </div>

    {{-- 1. THE PODIUM (TOP 3) --}}
    {{-- Fix: Mengubah 'pt-8' menjadi 'pt-20' agar mahkota tidak menutupi tombol --}}
    <div class="flex justify-center items-end gap-2 md:gap-6 pt-20 px-2 mb-8 relative z-10">

        {{-- JUARA 2 --}}
        @if($topThree->count() >= 2)
        <div class="relative group cursor-pointer"
            @click="inspectUser('{{ $topThree[1]->name }}', 'https://ui-avatars.com/api/?name={{ urlencode($topThree[1]->name) }}', {{ $topThree[1]->xp }}, {{ $topThree[1]->streak }}, 2)">
            <div class="flex flex-col items-center z-10 relative">
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-full border-4 border-slate-300 overflow-hidden shadow-lg mb-[-20px] z-20 bg-slate-200">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($topThree[1]->name) }}&background=cbd5e1&color=fff" class="w-full h-full object-cover">
                </div>
                <div class="w-24 md:w-32 h-32 bg-gradient-to-b from-slate-300 to-slate-400 rounded-t-2xl flex flex-col items-center justify-end pb-4 shadow-xl border-t border-white/30">
                    <span class="text-4xl font-black text-slate-600/50 mb-1">2</span>
                    <span class="text-xs font-bold text-white truncate w-full text-center px-2">{{ $topThree[1]->name }}</span>
                    <span class="text-[10px] font-bold text-slate-700 bg-white/30 px-2 rounded-full mt-1">{{ $topThree[1]->xp }} XP</span>
                </div>
            </div>
        </div>
        @endif

        {{-- JUARA 1 --}}
        @if($topThree->count() >= 1)
        <div class="relative group cursor-pointer -mt-12" {{-- Margin negatif diperbesar agar lebih menonjol --}}
            @click="inspectUser('{{ $topThree[0]->name }}', 'https://ui-avatars.com/api/?name={{ urlencode($topThree[0]->name) }}', {{ $topThree[0]->xp }}, {{ $topThree[0]->streak }}, 1)">

            {{-- Mahkota --}}
            <div class="absolute -top-16 left-1/2 -translate-x-1/2 text-6xl animate-bounce drop-shadow-lg z-30">👑</div>

            <div class="flex flex-col items-center z-20 relative">
                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full border-4 border-yellow-400 overflow-hidden shadow-yellow-500/50 shadow-2xl mb-[-25px] z-20 bg-yellow-100 ring-4 ring-yellow-400/30">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($topThree[0]->name) }}&background=facc15&color=fff" class="w-full h-full object-cover">
                </div>
                <div class="w-28 md:w-40 h-48 bg-gradient-to-b from-yellow-400 to-yellow-600 rounded-t-2xl flex flex-col items-center justify-end pb-6 shadow-2xl border-t border-white/40 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-full bg-white/10 skew-y-12 translate-x-10"></div>

                    <span class="text-6xl font-black text-yellow-800/20 mb-1">1</span>
                    <span class="text-sm font-bold text-white truncate w-full text-center px-2">{{ $topThree[0]->name }}</span>
                    <span class="text-xs font-bold text-yellow-800 bg-white/40 px-3 py-0.5 rounded-full mt-1">{{ $topThree[0]->xp }} XP</span>
                </div>
            </div>
        </div>
        @endif

        {{-- JUARA 3 --}}
        @if($topThree->count() >= 3)
        <div class="relative group cursor-pointer"
            @click="inspectUser('{{ $topThree[2]->name }}', 'https://ui-avatars.com/api/?name={{ urlencode($topThree[2]->name) }}', {{ $topThree[2]->xp }}, {{ $topThree[2]->streak }}, 3)">
            <div class="flex flex-col items-center z-10 relative">
                <div class="w-16 h-16 md:w-20 md:h-20 rounded-full border-4 border-orange-300 overflow-hidden shadow-lg mb-[-20px] z-20 bg-orange-100">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($topThree[2]->name) }}&background=fdba74&color=fff" class="w-full h-full object-cover">
                </div>
                <div class="w-24 md:w-32 h-24 bg-gradient-to-b from-orange-400 to-orange-600 rounded-t-2xl flex flex-col items-center justify-end pb-4 shadow-xl border-t border-white/30">
                    <span class="text-4xl font-black text-orange-800/20 mb-1">3</span>
                    <span class="text-xs font-bold text-white truncate w-full text-center px-2">{{ $topThree[2]->name }}</span>
                    <span class="text-[10px] font-bold text-orange-900 bg-white/30 px-2 rounded-full mt-1">{{ $topThree[2]->xp }} XP</span>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- 2. THE BATTLE LIST (Rank 4-50) --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl p-1 md:p-6 shadow-sm border border-slate-200 dark:border-slate-700 relative z-20">

        <div class="px-4 py-2 flex items-center justify-between text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
            <span>Rank</span>
            <span>User</span>
            <span>XP</span>
        </div>

        <div class="overflow-y-auto max-h-[500px] custom-scrollbar space-y-2 pr-1">
            @forelse($restUsers as $index => $runner)
            @php
            $rank = $runner->rank;

            $tierColor = match (true) {
            $rank <= 10=> 'text-purple-500',
                $rank <= 25=> 'text-blue-500',
                    default => 'text-slate-500',
                    };

                    $tierName = match (true) {
                    $rank <= 10=> 'Elite Warrior',
                        $rank <= 25=> 'Veteran',
                            default => 'Novice',
                            };
                            @endphp


                            <div @click="inspectUser('{{ $runner->name }}', 'https://ui-avatars.com/api/?name={{ urlencode($runner->name) }}', {{ $runner->xp }}, {{ $runner->streak }}, {{ $rank }})"
                                class="flex items-center gap-4 p-3 rounded-2xl transition-all cursor-pointer border border-transparent group
                 {{ $runner->id === Auth::id() ? 'bg-indigo-50 border-indigo-200 dark:bg-indigo-900/20 dark:border-indigo-800 ring-2 ring-indigo-500/20' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50' }}">

                                <div class="w-10 text-center flex flex-col items-center">
                                    <span class="font-black {{ $tierColor }} italic text-lg leading-none">#{{ $rank }}</span>
                                    @if($rank % 3 == 0)
                                    <span class="text-[10px] text-green-500 font-bold flex items-center">▲</span>
                                    @elseif($rank % 4 == 0)
                                    <span class="text-[10px] text-red-500 font-bold flex items-center">▼</span>
                                    @else
                                    <span class="text-[10px] text-slate-300 font-bold">-</span>
                                    @endif
                                </div>

                                <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-slate-200 overflow-hidden border border-slate-100 shrink-0">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($runner->name) }}&background=random" class="w-full h-full object-cover">
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-slate-800 dark:text-white text-sm md:text-base truncate {{ $runner->id === Auth::id() ? 'text-indigo-600 dark:text-indigo-400' : '' }}">
                                        {{ $runner->name }}
                                        @if($runner->id === Auth::id()) <span class="bg-indigo-100 text-indigo-700 text-[10px] px-1.5 py-0.5 rounded ml-1">YOU</span> @endif
                                    </h4>
                                    <p class="text-xs {{ $tierColor }} font-medium truncate">{{ $tierName }}</p>
                                </div>

                                <div class="text-right">
                                    <div class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-300 text-xs md:text-sm font-extrabold shadow-sm">
                                        {{ number_format($runner->xp) }} XP
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8 text-slate-400 italic">
                                Belum ada penantang lain di papan bawah.
                            </div>
                            @endforelse
        </div>
    </div>

    {{-- 3. STICKY MY RANK --}}
    @if($myRank > 3)
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 w-[90%] md:w-[60%] lg:w-[40%] z-40">
        <div class="bg-slate-900/95 dark:bg-indigo-900/95 backdrop-blur-md text-white p-3 pr-5 rounded-2xl shadow-2xl flex items-center justify-between border border-white/10 transform hover:-translate-y-1 transition duration-300">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full border-2 border-indigo-400 overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-[10px] text-slate-300 font-bold uppercase tracking-wider">Peringkat Saya</p>
                    <p class="font-black text-xl leading-none text-indigo-300">#{{ $myRank }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-black text-lg">{{ number_format(Auth::user()->xp) }} XP</p>
            </div>
        </div>
    </div>
    @endif

    {{-- 4. MODAL INSPECT --}}
    <div x-show="showInspect" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center px-4 p-4">
        <div @click="showInspect = false" x-show="showInspect" x-transition.opacity class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>
        <div x-show="showInspect" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" class="relative bg-white dark:bg-slate-800 w-full max-w-sm rounded-3xl shadow-2xl overflow-hidden p-6 text-center border-4 border-slate-100 dark:border-slate-700">
            <div class="absolute top-4 left-4 bg-slate-900 text-white px-3 py-1 rounded-full text-xs font-black">RANK #<span x-text="rivalRank"></span></div>
            <div class="w-24 h-24 mx-auto rounded-full border-4 border-indigo-500 p-1 shadow-xl mb-4">
                <img :src="rivalAvatar" class="w-full h-full rounded-full object-cover bg-slate-200">
            </div>
            <h3 class="text-2xl font-black text-slate-800 dark:text-white" x-text="rivalName"></h3>
            <p class="text-indigo-500 font-bold text-sm uppercase tracking-widest mb-6">Nusa Warrior</p>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded-2xl">
                    <span class="text-2xl">⚡</span>
                    <p class="font-black text-slate-800 dark:text-white text-lg" x-text="rivalXp"></p>
                    <p class="text-[10px] text-slate-400 uppercase font-bold">Total XP</p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-700 p-3 rounded-2xl">
                    <span class="text-2xl">🔥</span>
                    <p class="font-black text-slate-800 dark:text-white text-lg" x-text="rivalStreak"></p>
                    <p class="text-[10px] text-slate-400 uppercase font-bold">Streak</p>
                </div>
            </div>
            <button @click="showInspect = false" class="w-full py-3 rounded-xl font-bold bg-slate-200 hover:bg-slate-300 text-slate-700 transition">Tutup</button>
        </div>
    </div>
</div>