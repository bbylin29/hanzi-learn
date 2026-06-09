<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Hanzi;
use App\Models\History;
/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home'); // halaman home kamu
})->name('home');


/*
|--------------------------------------------------------------------------
| HALAMAN FITUR
|--------------------------------------------------------------------------
*/

Route::get('/latihan', function (Request $request) {

    // ambil input
    $input = $request->hanzi;

    // kalau user input
    if ($input) {
        $data = Hanzi::where('character', $input)->first();
    }

    // kalau tidak ada input atau tidak ditemukan
    if (empty($data)) {
        $data = Hanzi::inRandomOrder()->first();
    }

    return view('latihan', [
        'hanzi' => $data->character ?? '你',
        'pinyin' => $data->pinyin ?? 'nǐ',
        'arti' => $data->meaning ?? 'kamu',
    ]);

})->name('latihan');

Route::post('/simpan', function (Illuminate\Http\Request $request) {

    try {
        \App\Models\History::create([
            'hanzi' => $request->hanzi,
            'pinyin' => $request->pinyin,
            'arti' => $request->arti,
            'score' => $request->score,
        ]);

        return response()->json(['success' => true]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ]);
    }

});

Route::get('/riwayat', function () {
    return view('riwayat');
})->name('riwayat');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');


/*
|--------------------------------------------------------------------------
| PROFILe
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| AUTH (LOGIN, REGISTER)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';