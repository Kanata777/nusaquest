<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Battle Arena - {{ $quiz->title }}</title>
    {{-- Meta viewport penting untuk responsivitas HP --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Inter:wght@400;600;800&display=swap');

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #020617;
            overflow: hidden; /* Mencegah scroll halaman */
            height: 100vh; /* Paksa tinggi layar penuh */
        }

        /* --- 1. LAYOUT UTAMA (FLEX COLUMN) --- */
        .arena-wrapper {
            position: relative;
            height: 100%;
            width: 100%;
            background-image: url("{{ asset('images/arena/arena-tanah-jawa.png') }}");
            background-size: cover;
            background-position: center bottom;
            
            display: flex;
            flex-direction: column; /* Susun vertikal: Top -> Stage -> Panel */
            justify-content: space-between;
        }

        .arena-overlay {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(0,0,0,0) 50%, rgba(2,6,23,0.9) 100%);
            pointer-events: none;
            z-index: 1;
        }

        /* --- 2. TOP HUD (Fixed di Atas) --- */
        .top-hud {
            flex-shrink: 0; /* Jangan mengecil */
            position: relative;
            z-index: 50;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 15px 20px;
            height: 80px; /* Tinggi pasti untuk HUD */
        }

        .timer-badge {
            background: rgba(15, 23, 42, 0.9);
            border: 2px solid #3b82f6;
            color: white;
            font-family: 'Black Ops One', cursive;
            font-size: 1.5rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
            transition: all 0.3s;
        }

        .timer-warning {
            border-color: #ef4444;
            color: #ef4444;
            box-shadow: 0 0 30px rgba(239, 68, 68, 0.6);
            animation: pulseRed 1s infinite;
        }
        @keyframes pulseRed { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }

        /* --- 3. BATTLE STAGE (AREA TENGAH - FLEXIBLE) --- */
        .battle-stage {
            flex: 1; /* Mengambil sisa ruang yang ada */
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: flex-end; /* Karakter berdiri di bawah area stage */
            padding: 0 5% 10px 5%; /* Spacing */
            min-height: 0; /* Penting untuk flex container */
        }

        .char-wrapper {
            position: relative;
            width: 35%; /* Responsif width */
            max-width: 250px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .char-sprite {
            max-height: 28vh; /* Tinggi sprite menyesuaikan tinggi layar */
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.6));
            transition: transform 0.1s;
        }

        /* --- 4. HP BARS --- */
        .hp-container {
            width: 120%;
            margin-bottom: 5px;
            background: rgba(2, 6, 23, 0.8);
            backdrop-filter: blur(4px);
            padding: 4px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .hp-label {
            display: flex;
            justify-content: space-between;
            color: white;
            font-weight: 700;
            font-size: 0.7rem;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .hp-track {
            height: 8px;
            background: #1e293b;
            border-radius: 4px;
            overflow: hidden;
        }

        .hp-fill {
            height: 100%;
            transition: width 0.4s ease-out;
        }
        .hp-hero { background: linear-gradient(90deg, #22c55e, #10b981); }
        .hp-monster { background: linear-gradient(90deg, #ef4444, #b91c1c); }

        /* --- 5. PANEL BAWAH (PANEL SOAL) --- */
        .panel-area {
            flex-shrink: 0; /* Jangan mengecil */
            position: relative;
            z-index: 50;
            background: rgba(15, 23, 42, 0.95);
            border-top: 2px solid #334155;
            padding: 15px 15px 25px 15px; /* Padding aman untuk HP */
            border-radius: 20px 20px 0 0;
            box-shadow: 0 -10px 50px rgba(0,0,0,0.8);
            
            /* Max height agar tidak menutupi seluruh layar di HP landscape */
            max-height: 45vh; 
            display: flex;
            flex-direction: column;
        }

        .question-card {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .question-text {
            color: #f8fafc;
            font-size: 1rem;
            font-weight: 700;
            text-align: center;
            line-height: 1.4;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .answers-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            overflow-y: auto; /* Scroll jika tombol terlalu banyak/tinggi */
        }

        .btn-answer {
            background: #1e293b;
            color: #e2e8f0;
            padding: 14px 10px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            border: 2px solid #334155;
            transition: all 0.1s;
            text-align: center; /* Center text di HP lebih rapi */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 50px;
        }

        /* State Classes */
        .btn-answer:active { transform: scale(0.98); border-color: #3b82f6; }
        .btn-answer.correct { background: #064e3b !important; border-color: #10b981 !important; color: white !important; }
        .btn-answer.wrong { background: #450a0a !important; border-color: #ef4444 !important; color: white !important; opacity: 0.7; }

        /* VS Badge */
        .vs-badge {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2.5rem;
            font-weight: 900;
            color: white;
            text-shadow: 0 4px 10px rgba(0,0,0,0.8);
            opacity: 0.3;
            pointer-events: none;
        }

        /* --- ANIMASI & FX --- */
        .dmg-float {
            position: absolute;
            top: -20px; left: 50%;
            transform: translateX(-50%);
            font-size: 2rem; font-weight: 900; color: #ef4444;
            text-shadow: 2px 2px 0 white;
            animation: floatUp 0.8s ease-out forwards;
            z-index: 100;
        }
        @keyframes floatUp { 0% { opacity: 1; transform: translate(-50%, 0); } 100% { opacity: 0; transform: translate(-50%, -60px); } }

        .anim-idle { animation: breathe 3s ease-in-out infinite; }
        @keyframes breathe { 0%, 100% { transform: scaleY(1); } 50% { transform: scaleY(1.02) translateY(-3px); } }

        .anim-atk-hero { animation: lungeRight 0.3s ease-in; }
        .anim-atk-monster { animation: lungeLeft 0.3s ease-in; }
        .anim-hit { animation: shakeHit 0.4s ease-in-out; filter: brightness(0.5) sepia(1) hue-rotate(-50deg) saturate(5); }

        @keyframes lungeRight { 50% { transform: translateX(50px) scale(1.1); } }
        @keyframes lungeLeft { 50% { transform: translateX(-50px) scale(1.1); } }
        @keyframes shakeHit { 0%,100% { transform: translateX(0); } 25% { transform: translateX(-10px); } 75% { transform: translateX(10px); } }

        /* --- MEDIA QUERIES UNTUK HP --- */
        @media (max-height: 700px) {
            /* Layar Pendek (HP Landscape/Kecil) */
            .char-sprite { max-height: 20vh; } 
            .top-hud { padding: 10px; height: 60px; }
            .timer-badge { width: 45px; height: 45px; font-size: 1rem; }
            .answers-grid { grid-template-columns: 1fr 1fr; } /* Tetap 2 kolom tapi kecil */
            .panel-area { padding: 10px; }
            .btn-answer { padding: 8px; min-height: 40px; font-size: 0.8rem; }
        }

        @media (max-width: 600px) {
            /* HP Portrait Biasa */
            .answers-grid { grid-template-columns: 1fr; /* 1 Kolom agar tombol besar */ }
            .question-text { font-size: 0.95rem; margin-bottom: 15px; }
            .char-wrapper { width: 40%; } /* Karakter lebih kecil sedikit */
            .vs-badge { font-size: 1.5rem; }
        }
    </style>
</head>

<body>

    <div class="arena-wrapper">
        <div class="arena-overlay"></div>

        <div class="top-hud">
            <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-10 h-10 bg-slate-800/80 rounded-full border border-slate-600 text-slate-300 hover:bg-rose-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </a>

            <div id="timer" class="timer-badge">30</div>

            <div class="bg-slate-800/80 backdrop-blur px-3 py-1 rounded-full border border-slate-600 text-right">
                <div class="text-[10px] text-slate-400 uppercase font-bold">Soal</div>
                <div class="text-white font-bold text-xs"><span id="qIndex">1</span> / {{ $battle->total_questions }}</div>
            </div>
        </div>

        <div class="battle-stage">
            
            <div class="char-wrapper">
                <div class="hp-container">
                    <div class="hp-label">
                        <span>{{ Str::limit($battle->hero->name, 10) }}</span> {{-- Limit nama agar tidak merusak layout --}}
                        <span id="heroHpText">{{ $battle->hero_hp }}</span>
                    </div>
                    <div class="hp-track">
                        <div id="heroHpBar" class="hp-fill hp-hero" style="width: {{ ($battle->hero_hp / 100) * 100 }}%"></div>
                    </div>
                </div>
                <div style="position: relative;">
                    <div id="heroEffect"></div>
                    <img id="heroSprite" 
                         class="char-sprite anim-idle"
                         src="{{ $battle->hero->image ? asset($battle->hero->image) : 'https://ui-avatars.com/api/?name='.urlencode($battle->hero->name).'&size=256&background=transparent' }}"
                         alt="Hero">
                </div>
            </div>

            <div class="vs-badge">VS</div>

            <div class="char-wrapper">
                <div class="hp-container">
                    <div class="hp-label">
                        <span style="margin-left: auto">{{ Str::limit($battle->monster->name, 10) }}</span>
                        <span style="order: -1" id="monsterHpText">{{ $battle->monster_hp }}</span>
                    </div>
                    <div class="hp-track">
                        <div id="monsterHpBar" class="hp-fill hp-monster" style="width: {{ ($battle->monster_hp / 100) * 100 }}%"></div>
                    </div>
                </div>
                <div style="position: relative;">
                    <div id="monsterEffect"></div>
                    <img id="monsterSprite" 
                         class="char-sprite anim-idle"
                         src="{{ $battle->monster->image ? asset($battle->monster->image) : 'https://ui-avatars.com/api/?name='.urlencode($battle->monster->name).'&size=256&background=transparent' }}"
                         alt="Monster"
                         style="transform: scaleX(-1);">
                </div>
            </div>
        </div>

        <div class="panel-area">
            <div class="question-card">
                <div id="questionText" class="question-text">
                    Mempersiapkan data...
                </div>

                <div id="answersBox" class="answers-grid">
                    </div>
            </div>
        </div>

    </div>

    <script>
        const battleId = {{ $battle->id }};
        const questions = @json($quiz->questions);
        
        let currentIndex = 0;
        let timer = 30;
        let interval;
        let isProcessing = false;

        let heroHP = {{ $battle->hero_hp }};
        let monsterHP = {{ $battle->monster_hp }};

        const heroSprite = document.getElementById("heroSprite");
        const monsterSprite = document.getElementById("monsterSprite");
        const timerEl = document.getElementById("timer");

        document.addEventListener("DOMContentLoaded", () => {
            if(questions.length > 0) {
                renderQuestion();
                startTimer();
            } else {
                document.getElementById("questionText").innerText = "Error: Soal tidak ditemukan.";
            }
        });

        function startTimer() {
            timer = 30;
            timerEl.innerText = timer;
            timerEl.classList.remove('timer-warning');
            
            clearInterval(interval);
            interval = setInterval(() => {
                timer--;
                timerEl.innerText = timer;
                
                if(timer <= 10) timerEl.classList.add('timer-warning');

                if (timer <= 0) {
                    clearInterval(interval);
                    submitAnswer(null); 
                }
            }, 1000);
        }

        function renderQuestion() {
            const q = questions[currentIndex];
            document.getElementById("qIndex").innerText = currentIndex + 1;
            document.getElementById("questionText").innerText = q.question;

            let html = "";
            q.answers.forEach(a => {
                html += `<button class="btn-answer" onclick="submitAnswer('${a.answer}')">${a.answer}</button>`;
            });

            document.getElementById("answersBox").innerHTML = html;
        }

        function submitAnswer(userAnswer) {
            if (isProcessing) return;
            isProcessing = true;
            clearInterval(interval);

            const btns = document.querySelectorAll('.btn-answer');
            btns.forEach(btn => {
                btn.disabled = true;
                if(btn.innerText.trim() == userAnswer) {
                    btn.style.borderColor = "#facc15"; 
                    btn.style.background = "#334155";
                }
            });

            fetch("{{ route('battle.answer') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    battle_id: battleId,
                    question_id: questions[currentIndex].id,
                    answer: userAnswer
                })
            })
            .then(res => res.json())
            .then(data => handleResult(data, userAnswer))
            .catch(err => {
                console.error(err);
                isProcessing = false;
            });
        }

        function handleResult(data, userAnswer) {
            const dmgToMonster = monsterHP - data.monster_hp;
            const dmgToHero = heroHP - data.hero_hp;

            heroHP = data.hero_hp;
            monsterHP = data.monster_hp;

            const btns = document.querySelectorAll('.btn-answer');
            btns.forEach(btn => {
                if(btn.innerText.trim() == userAnswer) {
                    if(data.is_correct) btn.classList.add('correct');
                    else btn.classList.add('wrong');
                }
            });

            if(data.is_correct) {
                attackSequence(heroSprite, monsterSprite, "monsterEffect", dmgToMonster, false);
            } else {
                attackSequence(monsterSprite, heroSprite, "heroEffect", dmgToHero, true);
            }

            setTimeout(updateHPUI, 400);

            const nextDelay = 1800;
            if (data.status !== 'ongoing') {
                setTimeout(() => window.location.href = "/battle/result/" + data.id, nextDelay);
            } else {
                currentIndex++;
                if (currentIndex < questions.length) {
                    setTimeout(() => {
                        isProcessing = false;
                        renderQuestion();
                        startTimer();
                    }, nextDelay);
                } else {
                    setTimeout(() => window.location.href = "/battle/result/" + data.id, nextDelay);
                }
            }
        }

        function attackSequence(attacker, victim, hitEffectId, dmg, isMonsterAtk) {
            attacker.classList.remove("anim-idle");
            if(isMonsterAtk) attacker.classList.add("anim-atk-monster");
            else attacker.classList.add("anim-atk-hero");

            setTimeout(() => {
                victim.classList.add("anim-hit");
                showDamage(hitEffectId, dmg);
            }, 250);

            setTimeout(() => {
                attacker.classList.remove("anim-atk-monster", "anim-atk-hero");
                attacker.classList.add("anim-idle");
                victim.classList.remove("anim-hit");
            }, 500);
        }

        function showDamage(targetId, value) {
            if(value <= 0) return;
            const div = document.createElement("div");
            div.className = "dmg-float";
            div.innerText = "-" + value;
            document.getElementById(targetId).appendChild(div);
            setTimeout(() => div.remove(), 800);
        }

        function updateHPUI() {
            document.getElementById("heroHpBar").style.width = heroHP + "%";
            document.getElementById("heroHpText").innerText = Math.max(0, heroHP);
            document.getElementById("monsterHpBar").style.width = monsterHP + "%";
            document.getElementById("monsterHpText").innerText = Math.max(0, monsterHP);
        }
    </script>
</body>
</html>