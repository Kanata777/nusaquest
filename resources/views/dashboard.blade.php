<!DOCTYPE html>
<html lang="id" x-data="dashboard()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <title>NusaQuest | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body
    class="min-h-screen flex transition-colors duration-500
           bg-slate-50 text-slate-900
           dark:bg-slate-900 dark:text-slate-100">

    <!-- SIDEBAR -->
    <aside
        class="w-64 md:flex hidden
               bg-slate-100 dark:bg-slate-950
               border-r border-slate-200 dark:border-slate-800
               flex-col p-6">

        <div class="flex items-center justify-between mb-10">
            <h1 class="text-2xl font-extrabold text-emerald-500">NusaQuest</h1>

            <button @click="toggleDark"
                class="p-2 rounded-xl bg-slate-200 dark:bg-slate-800 hover:scale-110 transition">
                <span x-show="!darkMode">🌞</span>
                <span x-show="darkMode">🌙</span>
            </button>
        </div>

        <nav class="space-y-3 font-semibold">

            <template x-for="item in menus" :key="item.page">
                <button
                    @click="setPage(item.page)"
                    :class="activePage === item.page
                        ? 'bg-emerald-100 dark:bg-slate-800 text-emerald-600 dark:text-emerald-400'
                        : 'hover:bg-slate-200 dark:hover:bg-slate-800'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition">
                    <span x-text="item.icon"></span>
                    <span x-text="item.label"></span>
                </button>
            </template>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl
                           hover:bg-red-100 dark:hover:bg-red-900
                           text-red-600 dark:text-red-400 font-semibold">
                    🚪 Logout
                </button>
            </form>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 flex flex-col md:flex-row">

        <!-- CONTENT -->
        <section class="flex-1 p-6 md:p-10">

            <!-- QUIZ -->
            <div x-show="activePage === 'quiz'" x-transition.opacity.scale.duration.300>
                @include('dashboard.quiz')
            </div>

            <!-- LEARN -->
            <div x-show="activePage === 'learn'" x-transition.opacity.scale.duration.300>
                @include('dashboard.learn')
            </div>

            <!-- PROFILE -->
            <div x-show="activePage === 'profile'" x-transition.slide.left.duration.300>
                @include('dashboard.profile')
            </div>

            <!-- LEADERBOARD -->
            <div x-show="activePage === 'leaderboard'" x-transition.opacity.duration.300>
                @include('dashboard.leaderboard')
            </div>

            <!-- CREATE -->
            <div x-show="activePage === 'create'" x-transition.slide.right.duration.300>
                @include('dashboard.create')
            </div>

        </section>

    </main>

    <!-- ALPINE SCRIPT -->
    <script>
        function dashboard() {
            return {
                /* ================= STATE ================= */
                activePage: 'quiz',
                darkMode: false,

                quiz: {
                    categories: [],
                    selectedCategory: null,
                    selectedQuizId: null,
                },

                menus: [{
                        page: 'profile',
                        label: 'Profile',
                        icon: '👤'
                    },
                    {
                        page: 'quiz',
                        label: 'Quiz',
                        icon: '⚔️'
                    },
                    {
                        page: 'learn',
                        label: 'Learn',
                        icon: '📚'
                    },
                    {
                        page: 'leaderboard',
                        label: 'Leaderboard',
                        icon: '🏆'
                    },
                    {
                        page: 'create',
                        label: 'Buat Quiz',
                        icon: '➕'
                    },
                ],

                /* ================= INIT ================= */
                async init() {
                    // Dark mode
                    if (localStorage.getItem('darkMode') === 'true') {
                        this.darkMode = true;
                        document.documentElement.classList.add('dark');
                    }

                    // Load quiz categories from database
                    try {
                        const res = await fetch('/api/quiz/categories');
                        this.quiz.categories = await res.json();
                    } catch (e) {
                        console.error('Gagal load quiz categories', e);
                    }
                },

                /* ================= QUIZ ================= */
                selectCategory(cat) {
                    this.quiz.selectedCategory = cat.slug;
                    this.quiz.selectedQuizId = cat.id;
                },

                startQuiz() {
                    if (!this.quiz.selectedQuizId) return;
                    window.location.href = `/quiz/${this.quiz.selectedQuizId}`;
                },

                /* ================= UI ================= */
                toggleDark() {
                    this.darkMode = !this.darkMode;
                    document.documentElement.classList.toggle('dark');
                    localStorage.setItem('darkMode', this.darkMode);
                },

                setPage(page) {
                    this.activePage = page;
                }
            }
        }
    </script>

</body>

</html>