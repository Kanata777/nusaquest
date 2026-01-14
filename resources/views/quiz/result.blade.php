<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Akhir</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-gradient-to-b from-black to-slate-900 flex items-center justify-center text-white">

    <div class="bg-slate-900/80 p-8 rounded-2xl w-full max-w-lg text-center">
        <h1 class="text-3xl font-bold mb-4">🏆 Pertarungan Selesai</h1>

        <p class="mb-2">Skor Akhir: <span class="font-bold text-yellow-400">120</span></p>
        <p class="mb-2">Jawaban Benar: 6</p>
        <p class="mb-2">Jawaban Salah: 2</p>
        <p class="mb-6">Waktu: 02:15</p>

        <div class="flex gap-4">
            <button class="w-full bg-emerald-600 hover:bg-emerald-700 py-3 rounded-xl">
                Main Lagi
            </button>
            <button class="w-full bg-slate-600 hover:bg-slate-700 py-3 rounded-xl">
                Menu Utama
            </button>
        </div>
    </div>

</body>

</html>