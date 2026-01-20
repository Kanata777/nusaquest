{{-- 
    NUSA-QUEST: KNOWLEDGE HUB (GALLERY VIEW)
    Features: Real-time Filtering, Progress Tracking, Responsive Grid
--}}

<div x-data="{ 
    activeRealm: 'jateng',
    searchQuery: '',
    selectedCategory: 'all',
    
    // Progress Data (Dari Controller)
    jatengProgress: {{ $jatengProgress }},
    jabarProgress: {{ $jabarProgress }},
    jatimProgress: {{ $jatimProgress }},

    // Filter Logic (Search & Category)
    matches(title, category) {
        const t = title.toLowerCase();
        const q = this.searchQuery.toLowerCase();
        const c = category.toLowerCase();
        
        const searchMatch = t.includes(q);
        const catMatch = this.selectedCategory === 'all' || c === this.selectedCategory;
        
        return searchMatch && catMatch;
    },

    setRealm(realm) {
        this.activeRealm = realm;
        // Reset filter saat ganti wilayah agar user melihat semua konten
        this.searchQuery = '';
        this.selectedCategory = 'all';
    }

}" class="flex flex-col h-full space-y-6 pb-20 md:pb-0">

    {{-- 1. HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black text-slate-800 dark:text-white flex items-center gap-3">
                <span class="text-4xl">📚</span> Pustaka Nusantara
            </h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1 ml-1">Pelajari budaya, kumpulkan XP, dan kuasai nusantara.</p>
        </div>
        
        {{-- Total XP Badge --}}
        <div class="hidden md:flex items-center bg-white dark:bg-slate-800 px-4 py-2 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <span class="text-xs font-bold text-slate-400 uppercase mr-2">Total XP</span>
            <span class="text-indigo-600 dark:text-indigo-400 text-xl font-black">{{ Auth::user()->xp }}</span>
        </div>
    </div>

    {{-- 2. REALM TABS (Navigasi Wilayah) --}}
    <div class="flex gap-2 overflow-x-auto pb-2 -mx-4 px-4 md:mx-0 md:px-0 md:grid md:grid-cols-3 md:pb-0">
        <button @click="setRealm('jabar')"
            :class="activeRealm === 'jabar' ? 'bg-emerald-600 text-white shadow-lg ring-2 ring-emerald-600 ring-offset-2 dark:ring-offset-slate-900' : 'bg-white dark:bg-slate-800 text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700'"
            class="flex-shrink-0 w-40 md:w-auto py-3 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 group">
            <span class="text-xl group-hover:scale-110 transition-transform">🍃</span> 
            <span>Jawa Barat</span>
        </button>
        <button @click="setRealm('jateng')"
            :class="activeRealm === 'jateng' ? 'bg-amber-600 text-white shadow-lg ring-2 ring-amber-600 ring-offset-2 dark:ring-offset-slate-900' : 'bg-white dark:bg-slate-800 text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700'"
            class="flex-shrink-0 w-40 md:w-auto py-3 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 group">
            <span class="text-xl group-hover:scale-110 transition-transform">👑</span> 
            <span>Jawa Tengah</span>
        </button>
        <button @click="setRealm('jatim')"
            :class="activeRealm === 'jatim' ? 'bg-rose-600 text-white shadow-lg ring-2 ring-rose-600 ring-offset-2 dark:ring-offset-slate-900' : 'bg-white dark:bg-slate-800 text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700'"
            class="flex-shrink-0 w-40 md:w-auto py-3 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-2 group">
            <span class="text-xl group-hover:scale-110 transition-transform">🔥</span> 
            <span>Jawa Timur</span>
        </button>
    </div>

    {{-- 3. STICKY TOOLBAR (Search & Filter) --}}
    <div class="sticky top-0 z-20 bg-slate-50/95 dark:bg-slate-950/95 backdrop-blur-md py-3 border-b border-transparent transition-all"
         :class="{'border-slate-200 dark:border-slate-800 shadow-sm': true}">
        <div class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari materi belajar..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:outline-none shadow-sm transition placeholder-slate-400">
            </div>
            
            <div class="flex gap-2 overflow-x-auto pb-1 md:pb-0 custom-scrollbar hide-scrollbar-mobile">
                <template x-for="cat in ['all', 'kuliner', 'sejarah', 'adat', 'bahasa', 'senjata']">
                    <button @click="selectedCategory = cat"
                        :class="selectedCategory === cat 
                            ? 'bg-slate-800 dark:bg-white text-white dark:text-slate-900 shadow-md' 
                            : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800'"
                        class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap capitalize transition-all flex-shrink-0">
                        <span x-text="cat === 'all' ? 'Semua Kategori' : cat"></span>
                    </button>
                </template>
            </div>
        </div>
    </div>

    {{-- 4. CONTENT AREA --}}
    <div class="flex-1">

        {{-- === WILAYAH: JAWA TENGAH === --}}
        <div x-show="activeRealm === 'jateng'" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4">
            
            {{-- Progress Bar --}}
            <div class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/30 dark:to-orange-900/30 border border-amber-200 dark:border-amber-800/50 rounded-2xl p-5 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-white dark:bg-amber-900 flex items-center justify-center text-amber-600 dark:text-amber-200 text-2xl shadow-sm">👑</div>
                    <div>
                        <h3 class="font-bold text-slate-800 dark:text-white text-lg">Progres Jawa Tengah</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Selesaikan semua materi untuk menguasai wilayah ini.</p>
                    </div>
                </div>
                <div class="w-full sm:w-64">
                    <div class="flex justify-between text-xs font-bold text-amber-700 dark:text-amber-400 mb-1.5">
                        <span>Penguasaan</span>
                        <span x-text="jatengProgress + '%'"></span>
                    </div>
                    <div class="w-full h-3 bg-white dark:bg-slate-800 rounded-full overflow-hidden border border-amber-100 dark:border-amber-900/50">
                        <div class="h-full bg-gradient-to-r from-amber-400 to-amber-600 rounded-full transition-all duration-1000" :style="'width: ' + jatengProgress + '%'"></div>
                    </div>
                </div>
            </div>

            {{-- Grid Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($materials->where('region', 'jateng') as $item)
                    {{-- Kartu Materi (Inline Logic untuk Link & Filter) --}}
                    <a href="{{ route('learn.show', $item->id) }}" 
                       x-show="matches('{{ $item->title }}', '{{ $item->category }}')"
                       class="group relative bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:shadow-amber-500/10 hover:-translate-y-1 transition-all duration-300 flex flex-col h-full cursor-pointer">
                        
                        <div class="h-40 bg-slate-200 relative overflow-hidden">
                            <img src="{{ $item->image }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition"></div>
                            
                            {{-- Badge Status --}}
                            @if($user->readMaterials->contains($item->id))
                            <div class="absolute top-3 right-3">
                                <span class="bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-sm flex items-center gap-1">
                                    ✅ Selesai
                                </span>
                            </div>
                            @endif
                        </div>

                        <div class="p-4 flex-1 flex flex-col">
                            <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider mb-1">{{ $item->category }}</span>
                            <h4 class="font-bold text-slate-800 dark:text-white mb-2 line-clamp-2 group-hover:text-amber-600 transition-colors">
                                {{ $item->title }}
                            </h4>
                            
                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800">
                                <span class="text-xs font-bold text-indigo-500">+{{ $item->xp_reward ?? 50 }} XP</span>
                                <span class="text-xs font-semibold text-slate-400 group-hover:translate-x-1 transition-transform flex items-center gap-1">
                                    Baca Detail <span>→</span>
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-12 text-center opacity-60">
                        <div class="text-4xl mb-3">📭</div>
                        <p class="text-slate-500 font-medium">Belum ada materi tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- === WILAYAH: JAWA BARAT === --}}
        <div x-show="activeRealm === 'jabar'" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" style="display: none;">
            
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/30 dark:to-teal-900/30 border border-emerald-200 dark:border-emerald-800/50 rounded-2xl p-5 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-white dark:bg-emerald-900 flex items-center justify-center text-emerald-600 dark:text-emerald-200 text-2xl shadow-sm">🍃</div>
                    <div>
                        <h3 class="font-bold text-slate-800 dark:text-white text-lg">Progres Jawa Barat</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Jelajahi keindahan budaya tanah pasundan.</p>
                    </div>
                </div>
                <div class="w-full sm:w-64">
                    <div class="flex justify-between text-xs font-bold text-emerald-700 dark:text-emerald-400 mb-1.5">
                        <span>Penguasaan</span>
                        <span x-text="jabarProgress + '%'"></span>
                    </div>
                    <div class="w-full h-3 bg-white dark:bg-slate-800 rounded-full overflow-hidden border border-emerald-100 dark:border-emerald-900/50">
                        <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full transition-all duration-1000" :style="'width: ' + jabarProgress + '%'"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($materials->where('region', 'jabar') as $item)
                    <a href="{{ route('learn.show', $item->id) }}" 
                       x-show="matches('{{ $item->title }}', '{{ $item->category }}')"
                       class="group relative bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-1 transition-all duration-300 flex flex-col h-full cursor-pointer">
                        
                        <div class="h-40 bg-slate-200 relative overflow-hidden">
                            <img src="{{ $item->image }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition"></div>
                            @if($user->readMaterials->contains($item->id))
                            <div class="absolute top-3 right-3">
                                <span class="bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-sm flex items-center gap-1">✅ Selesai</span>
                            </div>
                            @endif
                        </div>

                        <div class="p-4 flex-1 flex flex-col">
                            <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-1">{{ $item->category }}</span>
                            <h4 class="font-bold text-slate-800 dark:text-white mb-2 line-clamp-2 group-hover:text-emerald-600 transition-colors">{{ $item->title }}</h4>
                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800">
                                <span class="text-xs font-bold text-indigo-500">+{{ $item->xp_reward ?? 50 }} XP</span>
                                <span class="text-xs font-semibold text-slate-400 group-hover:translate-x-1 transition-transform flex items-center gap-1">Baca Detail <span>→</span></span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-12 text-center bg-slate-50 dark:bg-slate-800/50 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700">
                        <div class="text-4xl mb-3 opacity-50">🚧</div>
                        <p class="text-slate-500 font-bold">Materi Sedang Disiapkan</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- === WILAYAH: JAWA TIMUR === --}}
        <div x-show="activeRealm === 'jatim'" class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" style="display: none;">
            
            <div class="bg-gradient-to-r from-rose-50 to-pink-50 dark:from-rose-900/30 dark:to-pink-900/30 border border-rose-200 dark:border-rose-800/50 rounded-2xl p-5 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-white dark:bg-rose-900 flex items-center justify-center text-rose-600 dark:text-rose-200 text-2xl shadow-sm">🔥</div>
                    <div>
                        <h3 class="font-bold text-slate-800 dark:text-white text-lg">Progres Jawa Timur</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Rasakan semangat membara dari timur.</p>
                    </div>
                </div>
                <div class="w-full sm:w-64">
                    <div class="flex justify-between text-xs font-bold text-rose-700 dark:text-rose-400 mb-1.5">
                        <span>Penguasaan</span>
                        <span x-text="jatimProgress + '%'"></span>
                    </div>
                    <div class="w-full h-3 bg-white dark:bg-slate-800 rounded-full overflow-hidden border border-rose-100 dark:border-rose-900/50">
                        <div class="h-full bg-gradient-to-r from-rose-400 to-rose-600 rounded-full transition-all duration-1000" :style="'width: ' + jatimProgress + '%'"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($materials->where('region', 'jatim') as $item)
                    <a href="{{ route('learn.show', $item->id) }}" 
                       x-show="matches('{{ $item->title }}', '{{ $item->category }}')"
                       class="group relative bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:shadow-rose-500/10 hover:-translate-y-1 transition-all duration-300 flex flex-col h-full cursor-pointer">
                        
                        <div class="h-40 bg-slate-200 relative overflow-hidden">
                            <img src="{{ $item->image }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition"></div>
                            @if($user->readMaterials->contains($item->id))
                            <div class="absolute top-3 right-3">
                                <span class="bg-emerald-500 text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-sm flex items-center gap-1">✅ Selesai</span>
                            </div>
                            @endif
                        </div>

                        <div class="p-4 flex-1 flex flex-col">
                            <span class="text-[10px] font-bold text-rose-600 dark:text-rose-400 uppercase tracking-wider mb-1">{{ $item->category }}</span>
                            <h4 class="font-bold text-slate-800 dark:text-white mb-2 line-clamp-2 group-hover:text-rose-600 transition-colors">{{ $item->title }}</h4>
                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800">
                                <span class="text-xs font-bold text-indigo-500">+{{ $item->xp_reward ?? 50 }} XP</span>
                                <span class="text-xs font-semibold text-slate-400 group-hover:translate-x-1 transition-transform flex items-center gap-1">Baca Detail <span>→</span></span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-12 text-center bg-slate-50 dark:bg-slate-800/50 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700">
                        <div class="text-4xl mb-3 opacity-50">🚧</div>
                        <p class="text-slate-500 font-bold">Materi Sedang Disiapkan</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>