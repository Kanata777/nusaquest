<!DOCTYPE html>
<html lang="id" x-data="learnDetail()">
<head>
    <meta charset="UTF-8">
    <title>{{ $material->title }} | NusaQuest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased">

    <nav class="sticky top-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 px-6 h-16 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 font-bold transition">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Kembali ke Dashboard
        </a>
        <div class="text-xs font-bold px-3 py-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-slate-500 uppercase tracking-wider">
            {{ $material->category }}
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-8 md:py-12">
        
        <div class="relative w-full h-64 md:h-96 rounded-3xl overflow-hidden shadow-2xl mb-10 group">
            <img src="{{ $material->image }}" alt="{{ $material->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent"></div>
            
            <div class="absolute bottom-0 left-0 p-6 md:p-10 w-full">
                <span class="inline-flex items-center rounded-full bg-indigo-500/90 backdrop-blur px-3 py-1 text-xs font-bold text-white ring-1 ring-inset ring-indigo-400/30 mb-4">
                    {{ $material->region == 'jateng' ? 'Jawa Tengah' : ($material->region == 'jabar' ? 'Jawa Barat' : 'Jawa Timur') }}
                </span>
                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight mb-2 drop-shadow-lg">
                    {{ $material->title }}
                </h1>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-indigo-50 dark:bg-indigo-900/20 border-l-4 border-indigo-500 p-6 rounded-r-2xl">
                    <h3 class="text-xs font-extrabold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest mb-2">💡 Battle Insight</h3>
                    <p class="text-lg font-medium text-slate-800 dark:text-slate-200 leading-snug">
                        {{ $material->benefit_text }}
                    </p>
                </div>

                <article class="prose dark:prose-invert prose-lg max-w-none text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $material->content }}
                </article>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <h4 class="font-bold text-slate-800 dark:text-white mb-4">Status Pembelajaran</h4>
                    
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-xl transition-colors"
                             :class="isRead ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30' : 'bg-slate-100 text-slate-400 dark:bg-slate-800'">
                            <span x-show="isRead">✅</span>
                            <span x-show="!isRead">📖</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold" :class="isRead ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500'">
                                <span x-text="isRead ? 'Sudah Dipelajari' : 'Belum Selesai'"></span>
                            </p>
                            <p class="text-xs text-slate-400">
                                Reward: <span class="font-bold text-indigo-500">+{{ $material->xp_reward ?? 50 }} XP</span>
                            </p>
                        </div>
                    </div>

                    <button @click="markAsRead" 
                            :disabled="isRead || isLoading"
                            :class="isRead ? 'bg-slate-100 text-slate-400 cursor-not-allowed border-slate-200 dark:bg-slate-800 dark:text-slate-500 dark:border-slate-700' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 hover:-translate-y-1'"
                            class="w-full py-3.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 border border-transparent">
                        
                        <svg x-show="isLoading" class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        
                        <span x-text="isRead ? 'Materi Selesai' : 'Tandai Selesai & Klaim XP'"></span>
                    </button>
                    
                    <p x-show="!isRead" class="text-center text-xs text-slate-400 mt-4">
                        Baca materi hingga paham untuk membantu saat Battle Quiz nanti!
                    </p>
                </div>
            </div>

        </div>
    </main>

    <div x-show="showToast"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-10 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-300"
        style="display: none;"
        class="fixed bottom-6 right-6 z-[70] bg-slate-900/90 backdrop-blur-md text-white px-5 py-4 rounded-2xl shadow-2xl flex items-center gap-4 border border-slate-700/50">
        <div class="w-10 h-10 shrink-0 bg-indigo-500 rounded-full flex items-center justify-center text-xl animate-bounce">✨</div>
        <div>
            <h4 class="font-bold text-base text-indigo-300">Level Up!</h4>
            <p class="text-sm font-medium text-slate-200" x-text="toastMessage"></p>
        </div>
    </div>

    <script>
        function learnDetail() {
            return {
                isRead: {{ $isRead ? 'true' : 'false' }},
                materialId: {{ $material->id }},
                isLoading: false,
                showToast: false,
                toastMessage: '',

                async markAsRead() {
                    if (this.isRead) return;
                    this.isLoading = true;

                    try {
                        const response = await fetch(`/dashboard/learn/${this.materialId}/mark-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });
                        const data = await response.json();

                        if (data.status === 'success' || data.status === 'already_read') {
                            this.isRead = true;
                            if (data.new_xp) {
                                // Karena halaman ini statis (bukan SPA), kita tidak perlu hitung selisih di UI
                                // Cukup beritahu user
                                this.triggerToast(`XP Berhasil Diklaim!`);
                            }
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Terjadi kesalahan koneksi.');
                    } finally {
                        this.isLoading = false;
                    }
                },

                triggerToast(msg) {
                    this.toastMessage = msg;
                    this.showToast = true;
                    setTimeout(() => this.showToast = false, 3000);
                }
            }
        }
    </script>
</body>
</html>