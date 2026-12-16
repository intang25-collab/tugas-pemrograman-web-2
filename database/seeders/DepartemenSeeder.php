<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Seeder;

class DepartemenSeeder extends Seeder
{
    public function run(): void
    {
        Departemen::create(['name' => 'Sistem Informasi']);
        Departemen::create(['name' => 'Teknik Informatika']);
        Departemen::create(['name' => 'Teknologi Informasi']);
        Departemen::create(['name' => 'Pendidikan Teknologi Informasi']);
        Departemen::create(['name' => 'Bisnis Digital']);
        Departemen::create(['name' => 'Pascasarjana Ilmu Komputer']);
    }
}