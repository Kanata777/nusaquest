<div class="w-full min-h-[75vh] flex items-center justify-center px-4 py-8"
    x-data="quizFlow()" x-init="init()">

    <div class="w-full max-w-6xl">

        <!-- HEADER -->
        <div class="text-center mb-16">
            <div class="inline-block mb-4">
                <span class="text-6xl">⚔️</span>
            </div>

            <h2 class="text-5xl font-extrabold text-emerald-600 mb-4 tracking-tight">
                <span x-show="step === 'start'">Siap Bertarung?</span>
                <span x-show="step === 'category'">Pilih Kategori Quiz</span>
                <span x-show="step === 'quiz'">Pilih Quiz</span>
                <span x-show="step === 'playing'">Pertanyaan <span x-text="questionNumber"></span> dari <span x-text="maxQuestions"></span></span>
                <span x-show="step === 'result'">Hasil Quiz</span>
            </h2>

            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                <span x-show="step !== 'result'">Kumpulkan XP dan naik leaderboard global</span>
                <span x-show="step === 'result'">Pertarungan Selesai!</span>
            </p>
        </div>

        <!-- ================= START ================= -->
        <div x-show="step === 'start'" class="flex justify-center">
            <button
                @click="loadCategories()"
                class="px-16 py-6 rounded-full text-xl font-extrabold text-white
                       bg-gradient-to-r from-emerald-500 to-emerald-600
                       shadow-2xl shadow-emerald-500/50 animate-float-pulse
                       transition transform hover:scale-105 active:scale-95">
                Mulai Pertarungan 🚀
            </button>
        </div>

        <!-- ================= CATEGORY ================= -->
        <div x-show="step === 'category'"
            x-transition.opacity.scale.duration.300
            class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <template x-for="cat in categories" :key="cat.id">
                <button
                    @click="selectCategory(cat)"
                    class="h-40 rounded-3xl shadow-lg bg-white dark:bg-slate-800
                           flex flex-col items-center justify-center
                           transition-all duration-300 hover:scale-105">

                    <div class="text-5xl mb-3" x-text="cat.icon"></div>
                    <span class="font-bold text-lg" x-text="cat.name"></span>
                </button>
            </template>
        </div>

        <!-- ================= QUIZ LIST ================= -->
        <div x-show="step === 'quiz'"
            x-transition.opacity.scale.duration.300
            class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <template x-for="quiz in quizzes" :key="quiz.id">
                <button
                    @click="startQuiz(quiz.id)"
                    class="p-6 rounded-3xl bg-gradient-to-br from-emerald-500 to-emerald-600
                           text-white shadow-xl hover:scale-105 transition">

                    <h3 class="text-xl font-extrabold mb-2" x-text="quiz.title"></h3>
                    <p class="text-sm opacity-90" x-text="quiz.description"></p>
                </button>
            </template>
        </div>

        <!-- ================= PLAYING QUIZ ================= -->
        <div x-show="step === 'playing'"
            x-transition.opacity.scale.duration.300
            class="max-w-4xl mx-auto">

            <!-- Loading -->
            <div x-show="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-emerald-500 border-t-transparent"></div>
                <p class="mt-4 text-gray-600 dark:text-gray-300">Loading pertanyaan...</p>
            </div>

            <!-- Question Card -->
            <div x-show="!loading && currentQuestion"
                class="bg-white dark:bg-slate-800 rounded-3xl p-8 shadow-2xl">

                <!-- Progress Bar -->
                <div class="mb-6">
                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-300 mb-2">
                        <span>Progress</span>
                        <span x-text="`${questionNumber}/${totalQuestions}`"></span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-slate-700 rounded-full h-3">
                        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 h-3 rounded-full transition-all duration-300"
                            :style="`width: ${(questionNumber / totalQuestions) * 100}%`"></div>
                    </div>
                </div>

                <!-- Score Display -->
                <div class="flex justify-between mb-6 text-sm">
                    <div class="bg-emerald-100 dark:bg-emerald-900 px-4 py-2 rounded-lg">
                        <span class="text-emerald-700 dark:text-emerald-300 font-bold">Benar: <span x-text="correctAnswers"></span></span>
                    </div>
                    <div class="bg-red-100 dark:bg-red-900 px-4 py-2 rounded-lg">
                        <span class="text-red-700 dark:text-red-300 font-bold">Salah: <span x-text="wrongAnswers"></span></span>
                    </div>
                </div>

                <!-- Question Text -->
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white"
                        x-text="currentQuestion.question"></h3>
                </div>

                <!-- Answers -->
                <div class="space-y-4">
                    <template x-for="answer in currentQuestion.answers" :key="answer.id">
                        <button
                            @click="selectAnswer(answer)"
                            :disabled="answered"
                            :class="{
                                'bg-emerald-500 text-white': answered && answer.correct,
                                'bg-red-500 text-white': answered && selectedAnswerId === answer.id && !answer.correct,
                                'bg-gray-100 dark:bg-slate-700 hover:bg-emerald-100 dark:hover:bg-slate-600': !answered,
                                'opacity-50 cursor-not-allowed': answered && selectedAnswerId !== answer.id && !answer.correct
                            }"
                            class="w-full p-5 rounded-xl text-left font-medium transition-all duration-300 transform hover:scale-[1.02]">
                            <span x-text="answer.text"></span>

                            <!-- Icon benar/salah -->
                            <span x-show="answered && answer.correct" class="float-right text-2xl">✓</span>
                            <span x-show="answered && selectedAnswerId === answer.id && !answer.correct" class="float-right text-2xl">✗</span>
                        </button>
                    </template>
                </div>

                <!-- Next Button -->
                <div x-show="answered" class="mt-8 text-center">
                    <button
                        @click="loadNextQuestion()"
                        class="px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold rounded-full shadow-lg hover:scale-105 transition">
                        <span x-show="questionNumber < totalQuestions">Pertanyaan Selanjutnya →</span>
                        <span x-show="questionNumber >= totalQuestions">Lihat Hasil 🎉</span>
                    </button>
                </div>
            </div>

            <!-- Back Button -->
            <div class="mt-6 text-center">
                <button
                    @click="backToQuizList()"
                    class="text-gray-600 dark:text-gray-300 hover:text-emerald-600 transition">
                    ← Kembali ke Daftar Quiz
                </button>
            </div>
        </div>

        <!-- ================= RESULT SCREEN ================= -->
        <div x-show="step === 'result'"
            x-transition.opacity.scale.duration.300
            class="max-w-4xl mx-auto">

            <div class="bg-white dark:bg-slate-800 rounded-3xl p-12 shadow-2xl text-center">

                <!-- Trophy Icon -->
                <div class="text-8xl mb-6">🏆</div>

                <!-- Score -->
                <h3 class="text-4xl font-extrabold text-emerald-600 mb-4">
                    Skor Akhir: <span x-text="finalScore"></span>%
                </h3>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 my-8">
                    <div class="bg-emerald-100 dark:bg-emerald-900 p-6 rounded-2xl">
                        <div class="text-3xl font-bold text-emerald-600 dark:text-emerald-300" x-text="correctAnswers"></div>
                        <div class="text-sm text-gray-600 dark:text-gray-300 mt-2">Jawaban Benar</div>
                    </div>
                    <div class="bg-red-100 dark:bg-red-900 p-6 rounded-2xl">
                        <div class="text-3xl font-bold text-red-600 dark:text-red-300" x-text="wrongAnswers"></div>
                        <div class="text-sm text-gray-600 dark:text-gray-300 mt-2">Jawaban Salah</div>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900 p-6 rounded-2xl">
                        <div class="text-3xl font-bold text-blue-600 dark:text-blue-300" x-text="`+${xpEarned}`"></div>
                        <div class="text-sm text-gray-600 dark:text-gray-300 mt-2">XP Didapat</div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-4 justify-center mt-8">
                    <button
                        @click="restartQuiz()"
                        class="px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold rounded-full shadow-lg hover:scale-105 transition">
                        Main Lagi 🔄
                    </button>
                    <button
                        @click="backToQuizList()"
                        class="px-8 py-4 bg-gray-200 dark:bg-slate-700 text-gray-700 dark:text-gray-200 font-bold rounded-full hover:scale-105 transition">
                        Kembali ke Menu
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    @keyframes float-pulse {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }

    .animate-float-pulse {
        animation: float-pulse 2s ease-in-out infinite;
    }
</style>

<script>
    function quizFlow() {
        return {
            step: 'start',
            categories: [],
            quizzes: [],
            selectedCategory: null,
            currentQuizId: null,
            currentQuestion: null,
            loading: false,
            answered: false,
            selectedAnswerId: null,
            questionNumber: 0,
            maxQuestions: 5, // BATAS PERTANYAAN
            correctAnswers: 0,
            wrongAnswers: 0,
            finalScore: 0,
            xpEarned: 0,

            async init() {},

            async loadCategories() {
                this.step = 'category';
                const res = await fetch('/api/quiz/categories');
                this.categories = await res.json();
            },

            async selectCategory(cat) {
                this.selectedCategory = cat;
                this.step = 'quiz';

                const res = await fetch(`/api/quiz/by-category/${cat.id}`);
                this.quizzes = await res.json();
            },

            async startQuiz(id) {
                this.currentQuizId = id;
                this.step = 'playing';
                this.questionNumber = 0;
                this.correctAnswers = 0;
                this.wrongAnswers = 0;
                await this.loadQuestion();
            },

            async loadQuestion() {
                if (this.questionNumber >= this.maxQuestions) {
                    this.showResult();
                    return;
                }

                this.loading = true;
                this.answered = false;
                this.selectedAnswerId = null;
                this.questionNumber++;

                try {
                    const res = await fetch(`/api/quiz/${this.currentQuizId}/question`);
                    this.currentQuestion = await res.json();
                } catch (error) {
                    console.error('Error:', error);
                    alert('Gagal memuat pertanyaan');
                }

                this.loading = false;
            },

            selectAnswer(answer) {
                if (this.answered) return;

                this.answered = true;
                this.selectedAnswerId = answer.id;

                if (answer.correct) {
                    this.correctAnswers++;
                } else {
                    this.wrongAnswers++;
                }
            },

            async loadNextQuestion() {
                await this.loadQuestion();
            },

            async showResult() {
                this.finalScore = Math.round((this.correctAnswers / this.maxQuestions) * 100);
                this.xpEarned = this.correctAnswers * 10;
                this.step = 'result';

                // Submit ke backend (opsional)
                try {
                    await fetch('/api/quiz/submit-result', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            quiz_id: this.currentQuizId,
                            total_questions: this.maxQuestions,
                            correct_answers: this.correctAnswers,
                            score: this.finalScore,
                            xp_earned: this.xpEarned
                        })
                    });
                } catch (error) {
                    console.error('Failed to submit result:', error);
                }
            },

            restartQuiz() {
                this.startQuiz(this.currentQuizId);
            },

            backToQuizList() {
                this.step = 'quiz';
                this.currentQuestion = null;
                this.questionNumber = 0;
                this.correctAnswers = 0;
                this.wrongAnswers = 0;
            }
        }
    }
</script>