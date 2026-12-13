<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            ['title' => 'Belajar Laravel Dasar', 'author' => 'Ahmad', 'is_available' => true, 'member_id' => null],
            ['title' => 'Pemrograman Web Lanjut', 'author' => 'Budi', 'is_available' => true, 'member_id' => null],
            ['title' => 'Algoritma dan Struktur Data', 'author' => 'Siti', 'is_available' => true, 'member_id' => null],
        ]);
    }
}
