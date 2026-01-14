<!DOCTYPE html>
<html lang="id" x-data="choicePage()">

<head>
    <meta charset="UTF-8">
    <title>NusaQuest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css'])

    <!-- Alpine -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-white text-slate-800 overflow-hidden">

    <!-- SOUND -->
    <audio id="clickSound">
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-modern-technology-select-3124.mp3" type="audio/mpeg">
    </audio>

    <!-- TRANSITION OVERLAY -->
    <div
        x-show="isRedirecting"
        x-transition.opacity.duration.500ms
        class="fixed inset-0 bg-black z-50 flex items-center justify-center
               text-white text-2xl font-bold">
        <span x-text="loadingText"></span>
    </div>

    <!-- ================= HERO ================= -->
    <section
        class="relative min-h-screen flex items-center justify-center"
        style="background-image:url('https://images.unsplash.com/photo-1557409518-691ebcd96038'); background-size:cover; background-position:center;">

        <div class="absolute inset-0 bg-white/80 backdrop-blur"></div>

        <div class="relative z-10 max-w-5xl w-full px-6 text-center">

            <h1 class="text-6xl font-extrabold text-emerald-600 mb-6">
                NusaQuest
            </h1>

            <p class="text-xl mb-14 opacity-80">
                Pilih bagaimana kamu memulai petualangan hari ini
            </p>

            <!-- OPTIONS -->
            <div class="grid md:grid-cols-2 gap-10">

                <!-- CARD 1 : KNOWLEDGE -->
                <div
                    class="card bg-gradient-to-br from-emerald-500 to-emerald-700"
                    @mousemove="parallax($event, $el)"
                    @mouseleave="reset($el)"
                    @click="goTo('/knowledge', 'Menuju Pengetahuan...')">

                    <div class="card-inner">
                        <span class="text-6xl mb-4">🧭</span>
                        <h2 class="text-2xl font-bold mb-2">
                            Aku ingin tahu sedikit
                        </h2>
                        <p class="opacity-90">
                            Jelajahi wawasan Nusantara dengan santai
                        </p>
                    </div>
                </div>

                <!-- CARD 2 : QUIZ -->
                <div
                    class="card bg-gradient-to-br from-indigo-500 to-indigo-700"
                    @mousemove="parallax($event, $el)"
                    @mouseleave="reset($el)"
                    @click="goTo('/quiz', 'Menuju Quiz...')">

                    <div class="card-inner">
                        <span class="text-6xl mb-4">🎯</span>
                        <h2 class="text-2xl font-bold mb-2">
                            Aku ingin mengerjakan quiz
                        </h2>
                        <p class="opacity-90">
                            Langsung uji kemampuanmu sekarang
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= STYLE ================= -->
    <style>
        .card {
            height: 320px;
            border-radius: 2rem;
            color: white;
            cursor: pointer;
            transition: transform .3s ease, box-shadow .3s ease;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .25);
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-14px) scale(1.05);
            box-shadow: 0 35px 70px rgba(0, 0, 0, .35);
        }

        .card-inner {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            text-align: center;
            transition: transform .2s ease;
        }
    </style>

    <!-- ================= SCRIPT ================= -->
    <script>
        function choicePage() {
            return {
                isRedirecting: false,
                loadingText: '',

                parallax(e, el) {
                    const x = (e.offsetX / el.clientWidth - 0.5) * 20
                    const y = (e.offsetY / el.clientHeight - 0.5) * 20
                    el.querySelector('.card-inner')
                        .style.transform = `rotateX(${-y}deg) rotateY(${x}deg)`
                },

                reset(el) {
                    el.querySelector('.card-inner')
                        .style.transform = 'rotateX(0) rotateY(0)'
                },

                goTo(url, text) {
                    this.loadingText = text
                    this.isRedirecting = true
                    document.getElementById('clickSound').play()

                    setTimeout(() => {
                        window.location.href = url
                    }, 600)
                }
            }
        }
    </script>

</body>

</html>