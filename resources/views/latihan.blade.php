@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">Latihan Menulis Hanzi</h1>

<!-- INPUT -->
<form action="{{ route('latihan') }}" method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">
    <input type="text" name="hanzi" value="{{ $hanzi }}"
        class="border rounded px-3 py-2 w-full sm:w-48">
    <button class="bg-green-500 text-white px-4 py-2 rounded">
        Ganti
    </button>
</form>

<!-- GRID -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- CANVAS -->
    <div class="lg:col-span-2 bg-white p-4 rounded-xl shadow">

        <h2 class="font-semibold mb-3">Area Menulis</h2>

        <div class="relative w-full aspect-square max-h-[400px] mx-auto">

            <!-- HANZI TRANSPARAN -->
            <h1 class="absolute inset-0 flex items-center justify-center 
                text-[120px] opacity-10 pointer-events-none">
                {{ $hanzi }}
            </h1>

            <canvas id="canvas"
                class="w-full h-full border rounded-lg bg-white">
            </canvas>

        </div>

        <!-- BUTTON -->
        <div class="flex gap-3 mt-4">
            <button onclick="clearCanvas()"
                class="bg-red-500 text-white px-4 py-2 rounded">
                Hapus
            </button>

            <button onclick="checkResult()"
                class="bg-green-500 text-white px-4 py-2 rounded">
                Cek
            </button>
        </div>

    </div>

    <!-- INFO -->
    <div class="bg-white p-4 rounded-xl shadow">

        <h2 class="font-semibold mb-3">Informasi Hanzi</h2>

        <div class="text-5xl text-center mb-4">{{ $hanzi }}</div>

        <p class="text-gray-500 text-sm">Pinyin</p>
        <p class="mb-2">{{ $pinyin }}</p>

        <p class="text-gray-500 text-sm">Arti</p>
        <p>{{ $arti }}</p>
        <button onclick="speakHanzi()"
        class="mt-4 w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg">
        🔊 Dengarkan Audio
        </button>
    </div>

</div>
<input type="hidden" id="hanziVal" value="{{ $hanzi }}">
<input type="hidden" id="pinyinVal" value="{{ $pinyin }}">
<input type="hidden" id="artiVal" value="{{ $arti }}">
<!-- SKOR -->
<div class="mt-6 flex justify-center">
<div class="bg-white px-6 py-4 rounded-xl shadow text-center w-60">
    <p class="text-gray-500">Skor Kamu</p>
    <h2 id="scoreText" class="text-2xl font-bold text-green-600">0%</h2>
    <p id="feedbackText" class="mt-2 text-sm text-gray-600">
        Belum ada penilaian
    </p>
</div>
</div>

<!-- SCRIPT -->
<script>
const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");

let drawing = false;
let strokeCount = 0;

// 👉 jumlah stroke target (sementara manual)
const targetStroke = 6; // contoh: 好 = 6 stroke

// resize canvas
function resizeCanvas() {
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width;
    canvas.height = rect.height;

    ctx.lineWidth = 6;
    ctx.lineCap = "round";
}

window.addEventListener("load", resizeCanvas);
window.addEventListener("resize", resizeCanvas);

// mulai gambar
canvas.addEventListener("mousedown", () => {
    drawing = true;
    strokeCount++; // hitung stroke
});

// selesai gambar
canvas.addEventListener("mouseup", () => {
    drawing = false;
    ctx.beginPath();
});

// gerak mouse
canvas.addEventListener("mousemove", draw);

function draw(e) {
    if (!drawing) return;

    const rect = canvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    ctx.lineTo(x, y);
    ctx.stroke();
    ctx.beginPath();
    ctx.moveTo(x, y);
}

// hapus canvas
function clearCanvas() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    strokeCount = 0; // reset stroke
}

// cek hasil (pakai stroke count)
function checkResult() {

let selisih = Math.abs(strokeCount - targetStroke);

let score = 100 - (selisih * 20);

if (strokeCount < targetStroke / 2) {
    score -= 20;
}

score = Math.max(0, Math.min(100, score));

document.getElementById("scoreText").innerText = score + "%";

let feedback = "";

if (score >= 90) {
    feedback = "Sangat baik! Tulisanmu sudah sangat mirip.";
} 
else if (score >= 70) {
    feedback = "Bagus, tapi masih bisa diperbaiki.";
} 
else if (score >= 40) {
    feedback = "Cukup, perhatikan jumlah stroke lagi.";
} 
else {
    feedback = "Masih kurang tepat, coba ulangi lagi.";
}

document.getElementById("feedbackText").innerText = feedback;

fetch("/simpan", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
    },
    body: JSON.stringify({
        hanzi: document.getElementById("hanziVal").value,
        pinyin: document.getElementById("pinyinVal").value,
        arti: document.getElementById("artiVal").value,
        score: score
    })
});
}
function speakHanzi() {
    let btn = event.target;
    btn.innerText = "🔊 Memutar...";

    let utterance = new SpeechSynthesisUtterance("{{ $hanzi }}");
    utterance.lang = "zh-CN";

    utterance.onend = function () {
        btn.innerText = "🔊 Dengarkan Audio";
    };

    speechSynthesis.speak(utterance);
}
</script>

@endsection