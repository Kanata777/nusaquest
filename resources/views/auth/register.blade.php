<!DOCTYPE html>
<html lang="id" x-data="register()" x-init="init()">

<head>
    <meta charset="UTF-8">
    <title>Daftar | NusaQuest</title>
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
                type="button"
                @click="toggleDark"
                class="p-2 rounded-xl bg-slate-200 dark:bg-slate-700
                       hover:scale-110 transition">
                <span x-show="!darkMode">🌞</span>
                <span x-show="darkMode">🌙</span>
            </button>
        </div>

        <p class="text-sm opacity-70">
            Buat akun dan mulai petualangan belajarmu 🌏
        </p>

        <!-- FORM -->
        <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
            @csrf

            <!-- NAMA -->
            <div>
                <label class="text-sm font-semibold">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    x-model="name"
                    value="{{ old('name') }}"
                    placeholder="Nama kamu"
                    required
                    class="mt-2 w-full px-4 py-3 rounded-xl
                           bg-slate-100 dark:bg-slate-700
                           focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- EMAIL -->
            <div>
                <label class="text-sm font-semibold">Email</label>
                <input
                    type="email"
                    name="email"
                    x-model="email"
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com"
                    required
                    class="mt-2 w-full px-4 py-3 rounded-xl
                           bg-slate-100 dark:bg-slate-700
                           focus:outline-none focus:ring-2 focus:ring-emerald-500">

                <p x-show="email && !validEmail"
                    class="text-xs text-red-400 mt-1">
                    Email tidak valid
                </p>

                @error('email')
                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div>
                <label class="text-sm font-semibold">Password</label>

                <div class="relative mt-2">
                    <input
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        x-model="password"
                        placeholder="Minimal 8 karakter"
                        required
                        class="w-full px-4 py-3 rounded-xl
                               bg-slate-100 dark:bg-slate-700
                               focus:outline-none focus:ring-2 focus:ring-emerald-500">

                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-4 top-3 text-lg">
                        <span x-show="!showPassword">👁️</span>
                        <span x-show="showPassword">🙈</span>
                    </button>
                </div>

                <p class="text-xs mt-1"
                    :class="password.length >= 8 ? 'text-emerald-400' : 'text-red-400'">
                    Minimal 8 karakter
                </p>

                @error('password')
                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- CONFIRM PASSWORD -->
            <div>
                <label class="text-sm font-semibold">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    x-model="confirmPassword"
                    placeholder="Ulangi password"
                    required
                    class="mt-2 w-full px-4 py-3 rounded-xl
                           bg-slate-100 dark:bg-slate-700
                           focus:outline-none focus:ring-2 focus:ring-emerald-500">

                <p x-show="confirmPassword && !passwordMatch"
                    class="text-xs text-red-400 mt-1">
                    Password tidak sama
                </p>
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
                Buat Akun 🚀
            </button>
        </form>

        <!-- FOOTER -->
        <p class="text-center text-sm opacity-70">
            Sudah punya akun?
            <a href="{{ route('login') }}"
                class="text-emerald-400 font-bold hover:underline">
                Masuk
            </a>
        </p>
    </div>

    <!-- ALPINE SCRIPT -->
    <script>
        function register() {
            return {
                darkMode: false,
                showPassword: false,

                name: '',
                email: '',
                password: '',
                confirmPassword: '',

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

                get validEmail() {
                    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email);
                },

                get passwordMatch() {
                    return this.password === this.confirmPassword;
                },

                get formValid() {
                    return this.name &&
                        this.validEmail &&
                        this.password.length >= 8 &&
                        this.passwordMatch;
                }
            }
        }
    </script>

</body>

</html>