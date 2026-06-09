@extends('layouts.app')

@section('content')

<!-- HERO -->
<div class="w-full bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-6 md:p-10 mb-10">

    <div class="grid lg:grid-cols-2 gap-10 items-center">

        <!-- TEXT -->
        <div>
            <p class="text-green-600 font-semibold mb-2">Selamat Datang!</p>

            <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4">
                Belajar Hanzi dengan 
                <span class="text-green-600">Menulis</span> 
                dan 
                <span class="text-green-600">Mendengar</span>
            </h1>

            <p class="text-gray-600 mb-6">
                Latihan menulis hanzi secara interaktif dan dengarkan pelafalannya 
                dengan audio yang jelas.
            </p>
        </div>

        <!-- SEARCH CARD -->
        <div class="bg-white p-6 rounded-2xl shadow-md w-full">

            <h3 class="font-semibold text-lg mb-2">Mulai Belajar Sekarang</h3>
            <p class="text-sm text-gray-500 mb-4">
                Masukkan hanzi yang ingin kamu pelajari
            </p>

            <div class="flex gap-2 mb-4">
                <input 
                    type="text"
                    placeholder="Contoh: 你, 好, 学"
                    class="flex-1 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-400"
                >
                <button class="bg-green-600 text-white px-4 rounded-lg hover:bg-green-700">
                    Cari
                </button>
            </div>

            <p class="text-sm text-gray-500 mb-3">Kategori populer</p>

            <div class="flex flex-wrap gap-2">
                <button class="px-3 py-1 border rounded-lg text-sm hover:bg-green-100">Sehari-hari</button>
                <button class="px-3 py-1 border rounded-lg text-sm hover:bg-green-100">Sekolah</button>
                <button class="px-3 py-1 border rounded-lg text-sm hover:bg-green-100">Keluarga</button>
                <button class="px-3 py-1 border rounded-lg text-sm hover:bg-green-100">Makanan</button>
            </div>

        </div>

    </div>
</div>

<!-- FITUR -->
<div class="w-full grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

    <div class="bg-white p-5 rounded-xl shadow">
        <h4 class="font-semibold mb-1">Menulis Interaktif</h4>
        <p class="text-sm text-gray-500">Latihan menulis hanzi dengan canvas.</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h4 class="font-semibold mb-1">Audio Pronunciation</h4>
        <p class="text-sm text-gray-500">Dengarkan pelafalan hanzi.</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h4 class="font-semibold mb-1">Arti & Pinyin</h4>
        <p class="text-sm text-gray-500">Lihat arti dan pinyin.</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h4 class="font-semibold mb-1">Riwayat Belajar</h4>
        <p class="text-sm text-gray-500">Pantau progres belajar.</p>
    </div>

</div>

<!-- TIPS -->
<div class="w-full bg-green-50 border border-green-200 p-5 rounded-xl">
    <p class="text-sm text-gray-700">
        <span class="font-semibold text-green-700">Tips:</span>
        Latihan setiap hari biar cepat hafal.
    </p>
</div>

@endsection