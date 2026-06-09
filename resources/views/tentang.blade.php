@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- HEADER -->
    <div class="bg-white p-6 rounded-xl shadow mb-6 text-center">
        <div class="text-5xl mb-2">汉</div>
        <h1 class="text-2xl font-bold">Hanzi Learning</h1>
        <p class="text-gray-500">Writing & Pronunciation</p>

        <p class="mt-4 text-gray-600 max-w-2xl mx-auto">
            Aplikasi pembelajaran interaktif untuk membantu pengguna dalam memahami
            dan menulis huruf Mandarin (Hanzi) dengan benar melalui latihan menulis
            berbasis canvas dan audio pelafalan.
        </p>
    </div>

    <!-- FITUR -->
    <div class="grid md:grid-cols-2 gap-6">

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="font-semibold mb-2">✏️ Latihan Menulis Interaktif</h3>
            <p class="text-gray-600">
                Pengguna dapat berlatih menulis hanzi secara langsung menggunakan canvas
                dengan sistem evaluasi berbasis kesamaan bentuk dan arah goresan.
            </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="font-semibold mb-2">🔊 Audio Pronunciation</h3>
            <p class="text-gray-600">
                Setiap hanzi dilengkapi dengan pelafalan audio untuk membantu pengguna
                memahami cara pengucapan yang benar.
            </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="font-semibold mb-2">📖 Arti & Pinyin</h3>
            <p class="text-gray-600">
                Sistem menyediakan arti dan pinyin untuk setiap hanzi sehingga
                memudahkan proses pembelajaran bahasa Mandarin.
            </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="font-semibold mb-2">📊 Riwayat Belajar</h3>
            <p class="text-gray-600">
                Hasil latihan pengguna disimpan dan ditampilkan dalam bentuk riwayat
                untuk memantau perkembangan belajar.
            </p>
        </div>

    </div>

</div>
@endsection