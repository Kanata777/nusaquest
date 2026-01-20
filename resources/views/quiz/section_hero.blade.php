<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Hero - NusaQuest</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center p-4 bg-[url('https://images.unsplash.com/photo-1635329383404-c2c6b32df4c2?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-blend-overlay bg-black/80">

    <div class="max-w-6xl w-full">
        {{-- Header --}}
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400 mb-4 drop-shadow-lg">
                Pilih Kesatriamu
            </h1>
            <p class="text-slate-300 text-lg">Setiap hero memiliki kekuatan unik untuk melawan monster.</p>
        </div>

        {{-- Grid Hero --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- Loop Data Hero dari Database --}}
            @foreach(\App\Models\Hero::all() as $hero)
            <div class="group relative bg-slate-800/80 backdrop-blur-sm rounded-3xl p-6 border border-slate-700 hover:border-emerald-500 hover:bg-slate-800 transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_0_30px_rgba(16,185,129,0.3)]">

                {{-- Hero Image / Placeholder --}}
                <div class="h-48 w-full bg-slate-700/50 rounded-2xl mb-6 flex items-center justify-center overflow-hidden relative">
                    {{-- Logic Ubah Path: sprites -> cards, _sprite -> _card --}}
                    @php
                        $cardImage = str_replace(['sprites', '_sprite'], ['cards', '_card'], $hero->image);
                    @endphp

                    @if($hero->image)
                        {{-- Tampilkan Card --}}
                        <img src="{{ asset($cardImage) }}" 
                            class="h-full object-contain drop-shadow-2xl group-hover:scale-110 transition duration-500">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($hero->name) }}" class="h-full object-contain">
                    @endif

                    {{-- Badge Stats --}}
                    <div class="absolute top-2 right-2 flex gap-1">
                        <span class="bg-red-500/90 text-white text-xs font-bold px-2 py-1 rounded-lg">❤️ {{ $hero->base_hp }}</span>
                        <span class="bg-orange-500/90 text-white text-xs font-bold px-2 py-1 rounded-lg">⚔️ {{ $hero->base_attack }}</span>
                    </div>
                </div>

                {{-- Hero Info --}}
                <div class="text-center space-y-3">
                    <h2 class="text-2xl font-bold text-white group-hover:text-emerald-400 transition">{{ $hero->name }}</h2>

                    <div class="bg-slate-900/50 rounded-xl p-3 border border-slate-700">
                        <p class="text-xs text-slate-400 uppercase font-bold tracking-wider mb-1">Skill Pasif</p>
                        <p class="text-sm text-emerald-300 font-medium">{{ $hero->passive_skill }}</p>
                    </div>

                    {{-- Form Submit --}}
                    <form action="{{ route('battle.start', $quiz->id) }}" method="POST" class="mt-6">
                        @csrf
                        {{-- Penting: Kirim ID Hero, bukan nama string --}}
                        <input type="hidden" name="hero_id" value="{{ $hero->id }}">

                        <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold rounded-xl shadow-lg transform active:scale-95 transition flex items-center justify-center gap-2">
                            <span>Pilih Hero Ini</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach

        </div>

        {{-- Back Button --}}
        <div class="text-center mt-12">
            <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-white transition font-medium">
                ← Kembali ke Peta
            </a>
        </div>
    </div>

</body>

</html>