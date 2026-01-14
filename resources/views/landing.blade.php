<!DOCTYPE html>
<html lang="id" x-data="landing()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <title>NusaQuest</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body
    class="text-slate-800 bg-slate-50 transition-colors duration-500"
    :class="{ 'dark bg-slate-900 text-slate-100': darkMode }">

    <!-- SCROLL PROGRESS -->
    <div class="fixed top-0 left-0 h-1 bg-emerald-500 z-50"
        :style="`width:${scrollProgress}%`"></div>

    <!-- NAVBAR -->
    <header
        class="fixed top-0 inset-x-0 z-40 transition-all duration-500"
        :class="scrolled ? 'bg-white/90 dark:bg-slate-900/90 backdrop-blur shadow' : 'bg-transparent'">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="font-extrabold text-xl text-emerald-600">NusaQuest</h1>

            <div class="flex gap-3 items-center">
                <button @click="toggleDark"
                    class="px-3 py-2 rounded-full bg-slate-200 dark:bg-slate-700
           transition hover:scale-110 flex items-center gap-1">

                    <span x-show="darkMode">🌙</span>
                    <span x-show="!darkMode">🌞</span>

                </button>


                <a href="{{ route('login') }}"
                    class="px-5 py-2 rounded-full bg-emerald-600 text-white font-bold transition hover:scale-105">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section id="hero"
        class="relative min-h-screen flex items-center justify-center"
        style="background-image:url('https://images.unsplash.com/photo-1557409518-691ebcd96038'); background-size:cover; background-position:center;">

        <div class="absolute inset-0 bg-white/80 dark:bg-slate-900/80 backdrop-blur"></div>

        <div class="relative z-10 text-center px-6 max-w-2xl"
            x-intersect="$el.classList.add('show')"
            class="opacity-0 translate-y-10 transition-all duration-1000">

            <h1 class="text-6xl font-extrabold text-emerald-600 mb-4">
                NusaQuest
            </h1>

            <p class="text-lg mb-10">
                Belajar sambil bermain mengenal Nusantara
            </p>

            <a href="{{ route('menu') }}"
                class="inline-block px-12 py-4 rounded-full bg-emerald-600 text-white text-lg font-bold
                       transition transform hover:scale-110 active:scale-95 shadow-lg">
                Ayo Mulai 🚀
            </a>

        </div>
    </section>

    <!-- DIVIDER -->
    <div class="relative bg-slate-50 dark:bg-slate-900">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none" class="w-full h-28">
            <path
                d="M0,60 C240,120 480,0 720,30 960,60 1200,120 1440,40 L1440,0 L0,0 Z"
                class="fill-white dark:fill-slate-900">
            </path>
        </svg>
        <div class="absolute bottom-0 inset-x-0 h-1 bg-emerald-500/40"></div>
    </div>

    <!-- TENTANG -->
    <section id="tentang"
        class="min-h-screen flex items-center py-32 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

            <div
                x-intersect="$el.classList.add('show')"
                class="opacity-0 translate-x-[-40px] transition-all duration-1000">
                <h2 class="text-4xl font-extrabold text-emerald-600 mb-6">
                    Tentang NusaQuest
                </h2>
                <p class="text-lg opacity-80">
                    Halaman dummy ini bisa kamu ganti nanti dengan
                    penjelasan, ilustrasi, atau konten lain sesuai kebutuhan.
                </p>
            </div>

            <div
                x-intersect="$el.classList.add('show')"
                class="opacity-0 translate-x-[40px] transition-all duration-1000 bg-emerald-100 dark:bg-slate-800
                       rounded-3xl h-80 flex items-center justify-center text-7xl shadow-inner">
                🌏
            </div>
        </div>
    </section>

    <!-- DIVIDER -->
    <div class="relative bg-white dark:bg-slate-900">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none" class="w-full h-28 rotate-180">
            <path
                d="M0,60 C240,120 480,0 720,30 960,60 1200,120 1440,40 L1440,0 L0,0 Z"
                class="fill-slate-50 dark:fill-slate-800">
            </path>
        </svg>
        <div class="absolute top-0 inset-x-0 h-1 bg-emerald-500/40"></div>
    </div>

    <!-- FITUR -->
    <section id="fitur"
        class="min-h-screen flex items-center py-32 bg-slate-50 dark:bg-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <h2 class="text-4xl font-extrabold mb-12">Fitur Utama</h2>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">
                <template x-for="fitur in features">
                    <div
                        class="bg-white dark:bg-slate-900 p-10 rounded-3xl font-semibold
                               shadow-lg transition hover:-translate-y-3 hover:scale-105">
                        <span x-text="fitur"></span>
                    </div>
                </template>
            </div>

        </div>
    </section>

    <!-- SCRIPT -->
    <script>
        function landing() {
            return {
                darkMode: false,
                scrolled: false,
                scrollProgress: 0,
                features: [
                    '🎯 Kuis Interaktif',
                    '🤖 AI Quiz',
                    '🏆 Leaderboard',
                    '📚 Edukasi Nusantara',
                    '🎮 Belajar Sambil Main',
                    '🌱 Gratis & Mudah'
                ],

                init() {
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 50;
                        this.scrollProgress =
                            (window.scrollY /
                                (document.body.scrollHeight - window.innerHeight)) * 100;
                    });
                },

                toggleDark() {
                    this.darkMode = !this.darkMode;
                }
            }
        }
    </script>

</body>

</html>