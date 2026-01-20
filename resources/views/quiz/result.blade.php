<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pertempuran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-slate-800 rounded-3xl shadow-2xl overflow-hidden border border-slate-700 text-center relative">
        
        {{-- Confetti Effect jika Menang --}}
        @if($battle->status == 'win')
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-0 left-1/4 w-2 h-2 bg-yellow-400 rounded-full animate-ping"></div>
                <div class="absolute top-10 right-1/4 w-3 h-3 bg-red-500 rounded-full animate-bounce"></div>
            </div>
        @endif

        {{-- HEADER RESULT --}}
        <div class="p-8 pb-0">
            @if($battle->status == 'win')
                <div class="w-24 h-24 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-emerald-500 animate-bounce">
                    <span class="text-6xl">🏆</span>
                </div>
                
                <h1 class="text-4xl font-black text-emerald-400 uppercase tracking-widest">VICTORY!</h1>
                
                {{-- Logika Pesan Menang (KO vs Decision) --}}
                @if($battle->monster_hp == 0)
                    <p class="text-slate-400 mt-2 font-medium">Monster berhasil dimusnahkan (K.O)!</p>
                @else
                    <p class="text-slate-400 mt-2 font-medium">Menang Angka! Anda bertahan lebih baik.</p>
                    <p class="text-xs text-slate-500 mt-1">(HP Hero: {{ $battle->hero_hp }} vs Monster: {{ $battle->monster_hp }})</p>
                @endif

            @else
                <div class="w-24 h-24 bg-rose-500/20 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-rose-500">
                    <span class="text-6xl">💀</span>
                </div>
                
                <h1 class="text-4xl font-black text-rose-500 uppercase tracking-widest">DEFEATED</h1>
                
                {{-- Logika Pesan Kalah (Gugur vs Decision) --}}
                @if($battle->hero_hp == 0)
                    <p class="text-slate-400 mt-2 font-medium">Kesatria gugur di medan perang.</p>
                @else
                    <p class="text-slate-400 mt-2 font-medium">Waktu Habis! HP Monster masih lebih tinggi.</p>
                    <p class="text-xs text-slate-500 mt-1">(HP Hero: {{ $battle->hero_hp }} vs Monster: {{ $battle->monster_hp }})</p>
                @endif
            @endif
        </div>

        {{-- SCORE CARD --}}
        <div class="p-6">
            <div class="bg-slate-900/50 rounded-2xl p-6 border border-slate-700 grid grid-cols-2 gap-4">
                
                {{-- Total Score --}}
                <div class="col-span-2 mb-2">
                    <div class="text-xs text-slate-400 uppercase font-bold tracking-wider">Total Skor</div>
                    <div class="text-4xl font-black text-yellow-400 drop-shadow-lg">{{ $battle->score }}</div>
                </div>

                {{-- Benar --}}
                <div class="bg-emerald-900/30 p-3 rounded-xl border border-emerald-500/30">
                    <div class="text-2xl mb-1">✅</div>
                    <div class="font-bold text-emerald-400">{{ $battle->correct_answers }} Benar</div>
                </div>

                {{-- Salah --}}
                <div class="bg-rose-900/30 p-3 rounded-xl border border-rose-500/30">
                    <div class="text-2xl mb-1">❌</div>
                    <div class="font-bold text-rose-400">{{ $battle->wrong_answers }} Salah</div>
                </div>
            </div>

            {{-- EXP REWARD (Jika Menang) --}}
            @if($battle->status == 'win')
            <div class="mt-6 flex items-center justify-center gap-2 text-indigo-300 font-bold bg-indigo-900/20 py-2 rounded-lg border border-indigo-500/20">
                <span>✨ XP Diterima:</span>
                <span class="text-white bg-indigo-600 px-2 py-0.5 rounded text-sm">+{{ $battle->quiz->xp_reward }} XP</span>
            </div>
            @endif
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="bg-slate-900 p-6 flex gap-3">
            <a href="{{ route('dashboard') }}" class="flex-1 py-3.5 rounded-xl font-bold text-slate-400 hover:text-white hover:bg-slate-800 transition border border-slate-700">
                Kembali
            </a>
            
            <a href="{{ route('quiz.hero', $battle->quiz_id) }}" class="flex-1 py-3.5 rounded-xl font-bold text-slate-900 bg-white hover:bg-emerald-400 transition shadow-lg flex items-center justify-center gap-2">
                <span>Main Lagi</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" /></svg>
            </a>
        </div>

    </div>

</body>
</html>