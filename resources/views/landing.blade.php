<!DOCTYPE html>
<html lang="id" x-data="landing()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NusaQuest - Jelajahi Budaya Nusantara</title>

    <!-- Load Tailwind FIRST -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Configuration for Dark Mode -->
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>

    <!-- Load Alpine.js AFTER Tailwind -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(16, 185, 129, 0.5);
            }

            50% {
                box-shadow: 0 0 40px rgba(16, 185, 129, 0.8);
            }
        }

        @keyframes slide-in {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes gradient-shift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        .float-animation-delay {
            animation: float 4s ease-in-out infinite;
            animation-delay: 0.5s;
        }

        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        .slide-in {
            animation: slide-in 0.8s ease-out forwards;
        }

        .gradient-animate {
            background-size: 200% 200%;
            animation: gradient-shift 8s ease infinite;
        }

        .hero-pattern {
            background-image:
                radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(168, 85, 247, 0.1) 0%, transparent 50%);
        }

        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
        }

        .icon-bounce {
            animation: float 2s ease-in-out infinite;
        }

        /* Smooth transition for all color changes */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
    </style>
</head>

<body class="bg-slate-50 dark:bg-slate-950 min-h-screen overflow-x-hidden">
    <!-- Dark Mode Toggle Button -->
    <div class="fixed top-6 right-6 z-50">
        <button @click="toggleDark()"
            class="relative overflow-hidden w-14 h-14 rounded-full bg-white dark:bg-slate-800 flex items-center justify-center text-2xl hover:scale-110 transition-all duration-300 shadow-xl border-2 border-slate-200 dark:border-slate-700 hover:shadow-2xl">
            <span x-show="!darkMode" class="transition-all">🌞</span>
            <span x-show="darkMode" class="transition-all">🌙</span>
        </button>
    </div>

    <!-- Floating Decorative Elements -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-20 left-10 text-6xl opacity-20 float-animation">🏛️</div>
        <div class="absolute top-40 right-20 text-5xl opacity-20 float-animation-delay">🎭</div>
        <div class="absolute bottom-32 left-1/4 text-7xl opacity-20 float-animation">👑</div>
        <div class="absolute bottom-20 right-1/3 text-6xl opacity-20 float-animation-delay">🗿</div>
        <div class="absolute top-1/3 right-10 text-5xl opacity-20 float-animation">🎨</div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 min-h-screen flex items-center justify-center px-4 py-12">
        <div class="max-w-6xl w-full">
            <!-- Hero Section -->
            <div class="text-center space-y-8 slide-in">
                <!-- Logo/Title -->
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-3 bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm px-6 py-3 rounded-full shadow-lg border border-slate-200 dark:border-slate-700">
                        <span class="text-4xl icon-bounce">📚</span>
                        <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Platform Pembelajaran</span>
                    </div>

                    <h1 class="text-6xl md:text-8xl font-black text-slate-800 dark:text-white leading-tight">
                        NUSAQUEST
                    </h1>

                    <p class="text-xl md:text-2xl font-bold text-slate-700 dark:text-slate-200 max-w-2xl mx-auto">
                        Jelajahi Kekayaan Budaya Nusantara
                    </p>

                    <p class="text-base md:text-lg text-slate-600 dark:text-slate-400 max-w-xl mx-auto">
                        Pelajari budaya Indonesia, kumpulkan XP, dan kuasai pengetahuan tentang Jawa Barat, Jawa Tengah, dan Jawa Timur dalam satu platform interaktif.
                    </p>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 mb-12">
                    <!-- Feature 1 -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-xl border border-slate-200 dark:border-slate-800 card-hover transition-all duration-300">
                        <div class="text-5xl mb-4">🍃</div>
                        <h3 class="text-lg font-bold text-emerald-600 dark:text-emerald-400 mb-2">Jawa Barat</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Jelajahi keindahan budaya tanah Pasundan</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-xl border border-slate-200 dark:border-slate-800 card-hover transition-all duration-300">
                        <div class="text-5xl mb-4">👑</div>
                        <h3 class="text-lg font-bold text-amber-600 dark:text-amber-400 mb-2">Jawa Tengah</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Pelajari warisan budaya Mataram</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-xl border border-slate-200 dark:border-slate-800 card-hover transition-all duration-300">
                        <div class="text-5xl mb-4">🔥</div>
                        <h3 class="text-lg font-bold text-rose-600 dark:text-rose-400 mb-2">Jawa Timur</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Rasakan semangat membara dari timur</p>
                    </div>
                </div>

                <!-- CTA Button -->
                <div class="space-y-6">
                    <a href="/login" class="inline-block group">
                        <button class="pulse-glow bg-slate-900 hover:bg-emerald-600 dark:bg-white dark:hover:bg-emerald-400 dark:text-slate-900 text-white px-12 py-5 rounded-2xl font-black text-xl shadow-2xl hover:scale-105 transition-all duration-300 flex items-center gap-3 mx-auto">
                            <span>🚀</span>
                            <span>AYO MULAI</span>
                            <span class="group-hover:translate-x-2 transition-transform">→</span>
                        </button>
                    </a>

                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Mulai petualangan budayamu sekarang!
                    </p>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 max-w-2xl mx-auto mt-16">
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-4 border border-slate-200 dark:border-slate-800 shadow-sm">
                        <div class="text-3xl font-black text-indigo-600 dark:text-indigo-400">50+</div>
                        <div class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase">Materi</div>
                    </div>
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-4 border border-slate-200 dark:border-slate-800 shadow-sm">
                        <div class="text-3xl font-black text-purple-600 dark:text-purple-400">3</div>
                        <div class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase">Wilayah</div>
                    </div>
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-4 border border-slate-200 dark:border-slate-800 shadow-sm">
                        <div class="text-3xl font-black text-pink-600 dark:text-pink-400">∞</div>
                        <div class="text-xs font-bold text-slate-600 dark:text-slate-400 uppercase">XP</div>
                    </div>
                </div>

                <!-- Categories Preview -->
                <div class="flex flex-wrap justify-center gap-3 mt-12">
                    <span class="bg-white dark:bg-slate-900 px-4 py-2 rounded-full text-xs font-bold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:border-indigo-300 dark:hover:border-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all cursor-pointer">
                        🍜 Kuliner
                    </span>
                    <span class="bg-white dark:bg-slate-900 px-4 py-2 rounded-full text-xs font-bold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:border-indigo-300 dark:hover:border-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all cursor-pointer">
                        📜 Sejarah
                    </span>
                    <span class="bg-white dark:bg-slate-900 px-4 py-2 rounded-full text-xs font-bold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:border-indigo-300 dark:hover:border-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all cursor-pointer">
                        🎭 Adat Istiadat
                    </span>
                    <span class="bg-white dark:bg-slate-900 px-4 py-2 rounded-full text-xs font-bold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:border-indigo-300 dark:hover:border-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all cursor-pointer">
                        🗣️ Bahasa
                    </span>
                    <span class="bg-white dark:bg-slate-900 px-4 py-2 rounded-full text-xs font-bold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:border-indigo-300 dark:hover:border-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all cursor-pointer">
                        ⚔️ Senjata Tradisional
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="relative z-10 text-center pb-8 px-4">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            © 2026 NusaQuest. Lestarikan budaya, wujudkan masa depan.
        </p>
    </div>

    <script>
        function landing() {
            return {
                darkMode: false,

                init() {
                    // Cek localStorage terlebih dahulu
                    const savedMode = localStorage.getItem('darkMode');

                    if (savedMode === 'true') {
                        this.darkMode = true;
                        document.documentElement.classList.add('dark');
                    } else if (savedMode === 'false') {
                        this.darkMode = false;
                        document.documentElement.classList.remove('dark');
                    } else {
                        // Jika tidak ada di localStorage, gunakan preferensi sistem
                        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                        this.darkMode = prefersDark;

                        if (prefersDark) {
                            document.documentElement.classList.add('dark');
                        } else {
                            document.documentElement.classList.remove('dark');
                        }
                    }

                    console.log('Dark Mode initialized:', this.darkMode);
                },

                toggleDark() {
                    this.darkMode = !this.darkMode;

                    if (this.darkMode) {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('darkMode', 'true');
                        console.log('Dark Mode enabled');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('darkMode', 'false');
                        console.log('Dark Mode disabled');
                    }
                }
            }
        }
    </script>
</body>

</html>