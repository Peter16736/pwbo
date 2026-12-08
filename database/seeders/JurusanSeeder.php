<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{   
    public function run(): void
    {
        Jurusan::create(['nama_jurusan' => 'Teknik Informatika']);
        Jurusan::create(['nama_jurusan' => 'Sistem Informasi']);
        Jurusan::create(['nama_jurusan' => 'Bisnis Digital']);
    }
}
