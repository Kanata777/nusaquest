<!DOCTYPE html>
<html lang="id" x-data="kategori()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <title>Pilih Kategori | NusaQuest</title>
    @vite(['resources/css/app.css','resources/js/app.js'])

    <!-- Alpine -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body
    class="min-h-screen bg-slate-50 text-slate-800 transition-colors duration-500"
    :class="{ 'dark bg-slate-900 text-slate-100': darkMode }">

    <!-- NAVBAR -->
    <header class="fixed top-0 inset-x-0 z-40 bg-white/90 dark:bg-slate-900/90 backdrop-blur shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="font-extrabold text-xl text-emerald-600">NusaQuest</h1>

            <button @click="toggleDark"
                class="px-3 py-2 rounded-full bg-slate-200 dark:bg-slate-700 transition hover:scale-110">
                <span x-show="darkMode">🌙</span>
                <span x-show="!darkMode">🌞</span>
            </button>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="pt-32 flex items-center justify-center px-6">
        <div
            class="w-full max-w-xl bg-white dark:bg-slate-800 rounded-3xl shadow-2xl p-10">

            <h2 class="text-4xl font-extrabold text-center text-emerald-600 mb-4">
                ⚔️ Pilih Kategori
            </h2>

            <p class="text-center opacity-80 mb-10">
                Tentukan arena pertarunganmu
            </p>

            <!-- KATEGORI -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                <template x-for="cat in categories" :key="cat.name">
                    <button
                        @click="selectedCategory = cat.slug"
                        :class="selectedCategory === cat.slug
                            ? 'ring-4 ring-emerald-400 scale-105 bg-emerald-600 text-white'
                            : 'bg-slate-100 dark:bg-slate-700 hover:bg-emerald-100 dark:hover:bg-slate-600'"
                        class="transition transform p-6 rounded-2xl font-bold text-center shadow active:scale-95">
                        <div class="text-3xl mb-2" x-text="cat.icon"></div>
                        <span x-text="cat.name"></span>
                    </button>
                </template>
            </div>

            <!-- INFO -->
            <p
                x-show="selectedCategory"
                x-transition
                class="text-center text-sm mb-6 text-emerald-500">
                Kategori dipilih:
                <strong x-text="selectedCategory"></strong>
            </p>

            <!-- BUTTON MULAI -->
            <button
                @click="goTo('{{ route('quiz.play') }}')"
                :disabled="!selectedCategory"
                :class="!selectedCategory
                    ? 'bg-gray-400 cursor-not-allowed'
                    : 'bg-emerald-600 hover:bg-emerald-700 hover:scale-105'"
                class="w-full py-4 rounded-full text-lg font-extrabold text-white
                       transition transform shadow-lg active:scale-95">
                Mulai Pertarungan 🚀
            </button>
        </div>
    </main>

    <!-- SCRIPT -->
    <script>
        function kategori() {
            return {
                darkMode: false,
                selectedCategory: null,
                categories: [{
                        name: 'Matematika',
                        slug: 'matematika',
                        icon: '🧮'
                    },
                    {
                        name: 'IPA',
                        slug: 'ipa',
                        icon: '🔬'
                    },
                    {
                        name: 'Sejarah',
                        slug: 'sejarah',
                        icon: '🏛️'
                    },
                    {
                        name: 'Umum',
                        slug: 'umum',
                        icon: '🌏'
                    }
                ],

                init() {},

                toggleDark() {
                    this.darkMode = !this.darkMode;
                },

                goTo(url) {
                    if (!this.selectedCategory) return;
                    window.location.href =
                        url + '?category=' + this.selectedCategory;
                }
            }
        }
    </script>

</body>

</html>