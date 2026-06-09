@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- LEFT -->
    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow">

        <h2 class="text-xl font-bold mb-4">Riwayat Belajar</h2>

        <table class="w-full text-sm">
            <thead class="border-b">
                <tr class="text-left text-gray-500">
                    <th>No</th>
                    <th>Hanzi</th>
                    <th>Skor</th>
                    <th>Waktu</th>
                </tr>
            </thead>

            <tbody>
                @foreach($histories as $i => $h)
                <tr class="border-b">
                    <td>{{ $i + 1 }}</td>
                    <td class="text-2xl">{{ $h->hanzi }}</td>
                    <td>{{ number_format($h->score, 1) }}</td>
                    <td>{{ $h->created_at->format('d M Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $histories->links() }}
        </div>

    </div>

    <!-- RIGHT -->
    <div class="space-y-4">

        <!-- TOTAL -->
        <div class="bg-white p-4 rounded-xl shadow">
            <p>Total Hanzi</p>
            <h2 class="text-2xl font-bold">{{ $totalHanzi }}</h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <p>Total Latihan</p>
            <h2 class="text-2xl font-bold">{{ $totalLatihan }}</h2>
        </div>

        <!-- TOP -->
        <div class="bg-white p-4 rounded-xl shadow">
            <h3 class="font-semibold mb-2">Hanzi Terbanyak</h3>

            @foreach($topHanzi as $t)
                <div class="flex justify-between">
                    <span class="text-xl">{{ $t->hanzi }}</span>
                    <span>{{ $t->total }}x</span>
                </div>
            @endforeach
        </div>

    </div>

</div>
@endsection