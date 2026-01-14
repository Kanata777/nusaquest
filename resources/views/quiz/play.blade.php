<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>NusaQuest – Battle Quiz</title>
    @vite('resources/css/app.css')

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body
    x-data="battleGame()"
    class="min-h-screen bg-[url('/public/images/naga.jpg')] bg-cover bg-center text-white overflow-hidden">

    <!-- FEEDBACK TOAST -->
    <div
        x-show="showFeedback"
        x-transition
        class="fixed top-6 inset-x-0 flex justify-center z-50">
        <div
            :class="isCorrect ? 'bg-emerald-600' : 'bg-red-600'"
            class="px-6 py-3 rounded-xl shadow-xl font-bold text-lg"
            x-text="feedbackText"></div>
    </div>

    <div class="min-h-screen bg-black/70 flex flex-col items-center p-6 gap-6">

        <!-- BOSS -->
        <div class="w-full max-w-4xl bg-red-900/70 p-4 rounded-2xl">
            <div class="flex items-center gap-4">
                <img
                    src="/images/naga2.jpeg"
                    class="w-32 transition transform duration-300"
                    :class="bossHit ? 'animate-shake scale-105' : ''">
                <div class="flex-1">
                    <div class="flex justify-between mb-1">
                        <h2 class="text-xl font-bold">🐉 Naga Nusantara</h2>
                        <span x-text="`HP: ${bossHp} / 100`"></span>
                    </div>
                    <div class="w-full bg-red-300 rounded-full h-4">
                        <div
                            class="bg-red-600 h-4 rounded-full transition-all duration-500"
                            :style="`width: ${bossHp}%`"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PLAYER -->
        <div class="w-full max-w-4xl bg-emerald-900/70 p-4 rounded-2xl">
            <div class="flex items-center gap-4">
                <img
                    src="/images/naga1.jpeg"
                    class="w-28 transition transform duration-300"
                    :class="playerHit ? 'animate-shake scale-105' : ''">
                <div class="flex-1">
                    <div class="flex justify-between mb-1">
                        <h2 class="text-xl font-bold">🧭 Petualang</h2>
                        <span x-text="`HP: ${playerHp} / 100`"></span>
                    </div>
                    <div class="w-full bg-emerald-300 rounded-full h-4">
                        <div
                            class="bg-emerald-600 h-4 rounded-full transition-all duration-500"
                            :style="`width: ${playerHp}%`"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- QUESTION -->
        <div class="w-full max-w-4xl bg-slate-900/80 p-6 rounded-2xl">
            <h3 class="text-center text-2xl font-semibold mb-6">
                5 × 6 = ?
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <template x-for="option in options" :key="option.text">
                    <button
                        @click="selectAnswer(option)"
                        :class="optionClass(option)"
                        class="p-4 rounded-xl font-semibold transition transform hover:scale-105"
                        x-text="option.text"></button>
                </template>
            </div>
        </div>

    </div>

    <!-- GAME SCRIPT -->
    <script>
        function battleGame() {
            return {
                bossHp: 80,
                playerHp: 90,
                bossHit: false,
                playerHit: false,
                showFeedback: false,
                isCorrect: false,
                feedbackText: '',

                options: [{
                        text: 'A. 25',
                        correct: false
                    },
                    {
                        text: 'B. 30',
                        correct: true
                    },
                    {
                        text: 'C. 35',
                        correct: false
                    },
                    {
                        text: 'D. 40',
                        correct: false
                    },
                ],

                selectAnswer(option) {
                    this.isCorrect = option.correct;
                    this.showFeedback = true;

                    if (option.correct) {
                        this.bossHp -= 20;
                        this.bossHit = true;
                        this.feedbackText = '⚔️ Serangan Tepat! Boss terkena damage!';
                    } else {
                        this.playerHp -= 15;
                        this.playerHit = true;
                        this.feedbackText = '💥 Serangan Gagal! Kamu terkena damage!';
                    }

                    setTimeout(() => {
                        this.showFeedback = false;
                        this.bossHit = false;
                        this.playerHit = false;
                    }, 1200);
                },

                optionClass(option) {
                    if (!this.showFeedback) return 'bg-slate-700 hover:bg-slate-600';
                    if (option.correct) return 'bg-emerald-600';
                    return 'bg-red-700 opacity-70';
                }
            }
        }
    </script>

    <!-- ANIMATION -->
    <style>
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-6px);
            }

            75% {
                transform: translateX(6px);
            }
        }

        .animate-shake {
            animation: shake 0.3s;
        }
    </style>

</body>

</html>