<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pengetahuan | NusaQuest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css'])

    <!-- Alpine JS -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-slate-50 text-slate-800">

    <!-- ================= HEADER ================= -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-extrabold text-emerald-600">
                📚 Pengetahuan Nusantara
            </h1>
            <a href="/"
                class="px-5 py-2 rounded-full bg-emerald-600 text-white font-semibold hover:scale-105 transition">
                Kembali
            </a>
        </div>
    </header>

    <!-- ================= CONTENT ================= -->
    <section
        x-data="knowledge()"
        class="max-w-7xl mx-auto px-6 py-20">

        <!-- FILTER -->
        <div class="flex flex-wrap gap-3 mb-12 justify-center">
            <template x-for="cat in categories" :key="cat">
                <button
                    @click="filter = cat"
                    :class="filter === cat
                    ? 'bg-emerald-600 text-white'
                    : 'bg-white text-slate-700 hover:bg-emerald-100'"
                    class="px-6 py-2 rounded-full font-semibold shadow transition">
                    <span x-text="cat"></span>
                </button>
            </template>
        </div>

        <!-- GRID -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

            <template x-for="item in filteredItems()" :key="item.id">
                <div
                    x-data="{ open:false }"
                    class="bg-white rounded-3xl shadow-lg p-6 transition hover:-translate-y-2 hover:shadow-2xl">
                    <!-- ICON -->
                    <div class="text-5xl mb-4" x-text="item.icon"></div>

                    <h2 class="text-xl font-extrabold mb-2" x-text="item.title"></h2>
                    <p class="opacity-70 mb-4" x-text="item.short"></p>

                    <button
                        @click="open = !open"
                        class="text-emerald-600 font-semibold hover:underline">
                        Lihat Penjelasan →
                    </button>

                    <!-- EXPAND -->
                    <div
                        x-show="open"
                        x-transition
                        class="mt-4 p-4 bg-emerald-50 rounded-xl text-sm leading-relaxed"
                        x-text="item.detail"></div>
                </div>
            </template>

        </div>
    </section>

    <!-- ================= SCRIPT ================= -->
    <script>
        function knowledge() {
            return {
                filter: 'Semua',
                categories: [
                    'Semua',
                    'Geografi',
                    'Sejarah',
                    'Budaya',
                    'Bahasa',
                    'Teknologi'
                ],
                items: [{
                        id: 1,
                        category: 'Geografi',
                        icon: '🌋',
                        title: 'Gunung Berapi Indonesia',
                        short: 'Indonesia berada di cincin api dunia',
                        detail: 'Indonesia memiliki lebih dari 120 gunung berapi aktif karena berada di pertemuan tiga lempeng tektonik besar dunia.'
                    },
                    {
                        id: 2,
                        category: 'Sejarah',
                        icon: '🏰',
                        title: 'Kerajaan Nusantara',
                        short: 'Majapahit, Sriwijaya, dan lainnya',
                        detail: 'Kerajaan besar seperti Majapahit dan Sriwijaya berperan penting dalam perdagangan dan penyebaran budaya di Asia Tenggara.'
                    },
                    {
                        id: 3,
                        category: 'Budaya',
                        icon: '🎭',
                        title: 'Tarian Tradisional',
                        short: 'Warisan budaya yang beragam',
                        detail: 'Setiap daerah di Indonesia memiliki tarian tradisional yang mencerminkan nilai, adat, dan sejarah masyarakatnya.'
                    },
                    {
                        id: 4,
                        category: 'Bahasa',
                        icon: '🗣️',
                        title: 'Bahasa Daerah',
                        short: 'Lebih dari 700 bahasa',
                        detail: 'Indonesia memiliki ratusan bahasa daerah yang memperkaya identitas nasional dan budaya lokal.'
                    },
                    {
                        id: 5,
                        category: 'Teknologi',
                        icon: '🤖',
                        title: 'Teknologi AI',
                        short: 'Masa depan pembelajaran',
                        detail: 'Teknologi kecerdasan buatan membantu pembelajaran menjadi lebih adaptif dan personal.'
                    },
                    {
                        id: 6,
                        category: 'Geografi',
                        icon: '🏝️',
                        title: 'Pulau Terbanyak',
                        short: 'Negara kepulauan terbesar',
                        detail: 'Indonesia memiliki lebih dari 17.000 pulau yang tersebar dari Sabang sampai Merauke.'
                    }
                ],

                filteredItems() {
                    if (this.filter === 'Semua') return this.items
                    return this.items.filter(i => i.category === this.filter)
                }
            }
        }
    </script>

</body>

</html>