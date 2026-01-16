<div
    x-show="activePage === 'learn'"
    x-transition.slide.left.duration.300
    x-data="knowledge()"
    class="space-y-10">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-extrabold text-emerald-500">
            📚 Pengetahuan Nusantara
        </h2>
    </div>

    <!-- FILTER -->
    <div class="flex flex-wrap gap-3 justify-center">
        <template x-for="cat in categories" :key="cat">
            <button
                @click="filter = cat"
                :class="filter === cat
                    ? 'bg-emerald-600 text-white'
                    : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-emerald-100 dark:hover:bg-slate-700'"
                class="px-5 py-2 rounded-full font-semibold shadow transition">
                <span x-text="cat"></span>
            </button>
        </template>
    </div>

    <!-- GRID -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <template x-for="item in filteredItems()" :key="item.id">
            <div
                x-data="{ open:false }"
                class="bg-white dark:bg-slate-800 rounded-3xl shadow-lg p-6
                       transition hover:-translate-y-2 hover:shadow-2xl">

                <div class="text-5xl mb-4" x-text="item.icon"></div>

                <h3 class="text-lg font-extrabold mb-2" x-text="item.title"></h3>
                <p class="opacity-70 mb-4 text-sm" x-text="item.short"></p>

                <button
                    @click="open = !open"
                    class="text-emerald-500 font-semibold hover:underline">
                    Lihat Penjelasan →
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="mt-4 p-4 bg-emerald-50 dark:bg-slate-700
                           rounded-xl text-sm leading-relaxed"
                    x-text="item.detail">
                </div>
            </div>
        </template>

    </div>
</div>