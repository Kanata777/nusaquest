<!DOCTYPE html>
<html lang="id" x-data="login()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <title>Masuk | NusaQuest</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body
    class="min-h-screen flex items-center justify-center
           bg-slate-50 text-slate-900
           dark:bg-slate-900 dark:text-slate-100
           transition-colors duration-500">

    <!-- CARD -->
    <div class="w-full max-w-md bg-white dark:bg-slate-800
                rounded-3xl shadow-2xl p-8 space-y-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-emerald-500">
                NusaQuest
            </h1>

            <!-- DARK MODE -->
            <button
                @click="toggleDark"
                class="p-2 rounded-xl bg-slate-200 dark:bg-slate-700
                       hover:scale-110 transition">
                <span x-show="!darkMode">🌞</span>
                <span x-show="darkMode">🌙</span>
            </button>
        </div>

        <p class="text-sm opacity-70">
            Masuk dan lanjutkan petualangan belajarmu 🚀
        </p>

        <!-- FORM -->
        <form class="space-y-5">

            <!-- EMAIL -->
            <div>
                <label class="text-sm font-semibold">Email</label>
                <input type="email"
                    x-model="email"
                    placeholder="email@contoh.com"
                    class="mt-2 w-full px-4 py-3 rounded-xl
                           bg-slate-100 dark:bg-slate-700
                           focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="text-sm font-semibold">Password</label>

                <div class="relative mt-2">
                    <input
                        :type="showPassword ? 'text' : 'password'"
                        x-model="password"
                        placeholder="Password kamu"
                        class="w-full px-4 py-3 rounded-xl
                               bg-slate-100 dark:bg-slate-700
                               focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    <button type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-4 top-3 text-lg">
                        <span x-show="!showPassword">👁️</span>
                        <span x-show="showPassword">🙈</span>
                    </button>
                </div>
            </div>

            <!-- REMEMBER + FORGOT -->
            <div class="flex justify-between items-center text-sm">
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                        x-model="remember"
                        class="rounded text-emerald-500">
                    Ingat saya
                </label>

                <a href="#"
                    class="text-emerald-400 font-semibold hover:underline">
                    Lupa password?
                </a>
            </div>

            <!-- SUBMIT -->
            <button
                type="submit"
                :disabled="!formValid"
                class="w-full py-3 rounded-xl font-extrabold
                       transition transform
                       bg-emerald-500 text-slate-900
                       hover:scale-105
                       disabled:opacity-50 disabled:hover:scale-100">
                Masuk 🔐
            </button>
        </form>

        <!-- FOOTER -->
        <p class="text-center text-sm opacity-70">
            Belum punya akun?
            <a href="{{ route('register') }}"
                class="text-emerald-400 font-bold hover:underline">
                Daftar
            </a>
        </p>
    </div>

    <!-- ALPINE SCRIPT -->
    <script>
        function login() {
            return {
                darkMode: false,
                showPassword: false,

                email: '',
                password: '',
                remember: false,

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
                },

                get formValid() {
                    return this.email && this.password.length >= 6;
                }
            }
        }
    </script>

</body>

</html>