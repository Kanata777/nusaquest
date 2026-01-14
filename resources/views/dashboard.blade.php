<!DOCTYPE html>
<html lang="id" x-data="dashboard()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <title>NusaQuest | Dashboard</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body
    class="min-h-screen flex transition-colors duration-500
           bg-slate-50 text-slate-900
           dark:bg-slate-900 dark:text-slate-100">

    <!-- SIDEBAR -->
    <aside
        class="w-64 bg-slate-100 dark:bg-slate-950
               border-r border-slate-200 dark:border-slate-800
               flex flex-col p-6">

        <!-- LOGO + DARK MODE -->
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-2xl font-extrabold text-emerald-500">
                NusaQuest
            </h1>

            <button
                @click="toggleDark"
                class="p-2 rounded-xl
                       bg-slate-200 dark:bg-slate-800
                       hover:scale-110 transition">

                <span x-show="!darkMode">🌞</span>
                <span x-show="darkMode">🌙</span>
            </button>
        </div>

        <!-- MENU -->
        <nav class="space-y-4 font-semibold">
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl
                      bg-emerald-100 dark:bg-slate-800
                      text-emerald-600 dark:text-emerald-400">
                🏠 Learn
            </a>

            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-800">
                🏆 Leaderboard
            </a>

            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-800">
                🎯 Quests
            </a>

            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-800">
                🛒 Shop
            </a>

            <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-800">
                👤 Profile
            </a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 flex">

        <!-- PATH -->
        <section class="flex-1 flex flex-col items-center justify-center relative">

            <!-- HEADER -->
            <div class="absolute top-6">
                <div
                    class="bg-emerald-500 text-slate-900 px-10 py-4
                           rounded-2xl font-extrabold text-lg shadow-xl">
                    SECTION 1, UNIT 1 <br>
                    <span class="text-sm font-semibold">Gunakan Frasa Dasar</span>
                </div>
            </div>

            <!-- PATH ITEM -->
            <div class="flex flex-col items-center gap-6 mt-24">
                <div class="w-20 h-20 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition">
                    ⭐
                </div>

                <div class="w-16 h-16 bg-slate-400 dark:bg-slate-700 rounded-full opacity-60 flex items-center justify-center">
                    ⭐
                </div>

                <div class="w-20 h-20 bg-slate-300 dark:bg-slate-700 rounded-2xl flex items-center justify-center">
                    🎁
                </div>

                <div class="w-16 h-16 bg-slate-400 dark:bg-slate-700 rounded-full opacity-60 flex items-center justify-center">
                    ⭐
                </div>

                <div class="w-16 h-16 bg-slate-300 dark:bg-slate-700 rounded-full opacity-40 flex items-center justify-center">
                    🏁
                </div>
            </div>
        </section>

        <!-- RIGHT PANEL -->
        <aside
            class="w-80 p-6 space-y-6
                   bg-slate-100 dark:bg-slate-900
                   border-l border-slate-200 dark:border-slate-800">

            <div class="flex justify-between text-sm font-bold">
                <span>🔥 0</span>
                <span>💎 500</span>
                <span>❤️ 5</span>
            </div>

            <div class="bg-slate-200 dark:bg-slate-800 rounded-2xl p-5">
                <h3 class="font-extrabold">Unlock Leaderboards</h3>
                <p class="text-sm opacity-70">
                    Selesaikan 10 pelajaran untuk mulai bersaing
                </p>
            </div>

            <div class="bg-slate-200 dark:bg-slate-800 rounded-2xl p-5 space-y-4">
                <div class="flex justify-between">
                    <h3 class="font-extrabold">Daily Quest</h3>
                    <span class="text-emerald-400 text-sm">VIEW ALL</span>
                </div>

                <div>
                    <p class="text-sm">⚡ Dapatkan 10 XP</p>
                    <div class="w-full h-3 bg-slate-300 dark:bg-slate-700 rounded-full mt-2">
                        <div class="w-0 h-full bg-emerald-500 rounded-full"></div>
                    </div>
                </div>
            </div>
        </aside>
    </main>

    <!-- ALPINE SCRIPT -->
    <script>
        function dashboard() {
            return {
                darkMode: false,

                init() {
                    if (localStorage.getItem('darkMode') === 'true') {
                        this.darkMode = true;
                        document.documentElement.classList.add('dark');
                    }
                },

                toggleDark() {
                    this.darkMode = !this.darkMode;
                    document.documentElement.classList.toggle('dark');
                    localStorage.setItem('darkMode', this.darkMode);
                }
            }
        }
    </script>

</body>

</html>