<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hanzi; 

class HanziSeeder extends Seeder
{
    public function run(): void
    {
        Hanzi::create([
            'character' => '你',
            'pinyin' => 'nǐ',
            'meaning' => 'kamu'
        ]);

        Hanzi::create([
            'character' => '好',
            'pinyin' => 'hǎo',
            'meaning' => 'baik'
        ]);

        Hanzi::create([
            'character' => '学',
            'pinyin' => 'xué',
            'meaning' => 'belajar'
        ]);

        Hanzi::create([
            'character' => '吃',
            'pinyin' => 'chī',
            'meaning' => 'makan'
        ]);
    }
}
