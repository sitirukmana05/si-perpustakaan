<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['nama_role' => 'Siswa']);
        Role::create(['nama_role' => 'Staf Perpustakaan']);
        Role::create(['nama_role' => 'Tata Usaha']);
    }
}
