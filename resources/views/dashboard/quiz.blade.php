<div x-show="activePage === 'quiz'"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-5"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="space-y-8 pb-10">

    {{-- 1. HEADER SECTION --}}
    <div class="relative rounded-3xl bg-gradient-to-r from-slate-900 to-slate-800 p-8 md:p-12 overflow-hidden shadow-2xl">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-center md:text-left space-y-2">
                <h2 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                    Arena Pertempuran ⚔️
                </h2>
                <p class="text-slate-300 text-lg max-w-xl">
                    Pilih tantanganmu, kalahkan monster penjaga, dan rebut <span class="text-emerald-400 font-bold">XP</span> sebanyak-banyaknya!
                </p>
            </div>
            
            <div class="flex gap-4">
                <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl p-4 text-center min-w-[100px]">
                    <div class="text-2xl font-black text-emerald-400">{{ \App\Models\Quiz::count() }}</div>
                    <div class="text-xs text-slate-300 uppercase font-bold tracking-wider">Misi</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. GRID KATEGORI --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach(\App\Models\Quiz::all() as $quiz)
        <div class="group relative bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-800 hover:border-emerald-500/50 dark:hover:border-emerald-500/50 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full">

            {{-- Card Header: Image/Gradient --}}
            <div class="h-48 relative overflow-hidden bg-slate-100 dark:bg-slate-800">
                
                {{-- XP Badge (Floating) --}}
                <div class="absolute top-4 right-4 z-20">
                    <div class="bg-slate-900/90 backdrop-blur text-emerald-400 text-xs font-bold px-3 py-1.5 rounded-full border border-emerald-500/30 shadow-lg flex items-center gap-1">
                        <span>⚡</span>
                        <span>{{ $quiz->xp_reward ?? 100 }} XP</span>
                    </div>
                </div>

                {{-- Difficulty Badge --}}
                <div class="absolute top-4 left-4 z-20">
                    <div class="bg-white/90 dark:bg-slate-900/90 backdrop-blur text-slate-600 dark:text-slate-300 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider border border-slate-200 dark:border-slate-700">
                        Level Normal
                    </div>
                </div>

                {{-- Image / Dynamic Gradient --}}
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-emerald-500/10 group-hover:scale-110 transition-transform duration-700"></div>
                
                {{-- Icon Placeholder (Jika tidak ada gambar real) --}}
                <div class="absolute inset-0 flex items-center justify-center text-6xl opacity-20 group-hover:scale-110 group-hover:opacity-30 transition-all duration-500">
                    {{-- Icon berubah sesuai ID agar variatif --}}
                    @if($quiz->id % 3 == 0) 📜 
                    @elseif($quiz->id % 3 == 1) 📐 
                    @else 🌍 @endif
                </div>

                {{-- Title Overlay (Gradient Bottom) --}}
                <div class="absolute bottom-0 left-0 w-full h-24 bg-gradient-to-t from-white dark:from-slate-900 to-transparent"></div>
            </div>

            {{-- Card Body --}}
            <div class="p-6 pt-2 flex-1 flex flex-col relative">
                
                {{-- Icon Kecil Floating di perbatasan gambar dan body --}}
                <div class="absolute -top-6 left-6 w-12 h-12 rounded-xl bg-white dark:bg-slate-800 shadow-lg border border-slate-100 dark:border-slate-700 flex items-center justify-center text-2xl z-10">
                    @if($quiz->quiz_category_id == 1) 🔢
                    @elseif($quiz->quiz_category_id == 2) 🔬
                    @else 📚 @endif
                </div>

                <div class="mt-4 mb-4">
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2 line-clamp-1 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                        {{ $quiz->title }}
                    </h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-2 leading-relaxed">
                        Taklukkan tantangan {{ $quiz->title }}. Buktikan pengetahuanmu sekarang!
                    </p>
                </div>

                {{-- Meta Info --}}
                <div class="flex items-center gap-4 mb-6 text-xs font-semibold text-slate-400 dark:text-slate-500">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span>{{ $quiz->questions()->count() }} Soal</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>~5 Menit</span>
                    </div>
                </div>

                {{-- Action Button --}}
                <div class="mt-auto">
                    <a href="{{ route('quiz.hero', $quiz->id) }}"
                        class="relative w-full group/btn flex items-center justify-center gap-2 py-3.5 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-bold overflow-hidden shadow-lg hover:shadow-emerald-500/30 transition-all duration-300">
                        
                        {{-- Hover Gradient Animation --}}
                        <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-emerald-500 to-cyan-500 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                        
                        <span class="relative z-10 group-hover/btn:text-white transition-colors">Mulai Battle</span>
                        <svg class="w-4 h-4 relative z-10 group-hover/btn:text-white transition-colors group-hover/btn:translate-x-1 duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>

            </div>
        </div>
        @endforeach
    </div>

    {{-- Empty State (Jika tidak ada quiz) --}}
    @if(\App\Models\Quiz::count() == 0)
    <div class="text-center py-20 bg-slate-50 dark:bg-slate-800/50 rounded-3xl border border-dashed border-slate-300 dark:border-slate-700">
        <div class="text-6xl mb-4">📭</div>
        <h3 class="text-xl font-bold text-slate-700 dark:text-slate-300">Belum Ada Misi Tersedia</h3>
        <p class="text-slate-500">Kembalilah nanti untuk tantangan baru!</p>
    </div>
    @endif
</div>