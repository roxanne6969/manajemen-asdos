<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed database dengan data awal.
     */
    public function run(): void
    {
        // Akun admin default (login via email)
        User::factory()->admin()->create([
            'name' => 'Administrator',
            'email' => 'admin@asdos.ac.id',
            'password' => 'password123',
        ]);

        // Akun dosen contoh (login via NIP)
        User::factory()->dosen()->create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'budi.santoso@asdos.ac.id',
            'nim_nip' => 'NIP198501012010',
        ]);

        User::factory()->dosen()->create([
            'name' => 'Prof. Siti Rahayu',
            'email' => 'siti.rahayu@asdos.ac.id',
            'nim_nip' => 'NIP197903152005',
        ]);

        // Akun mahasiswa contoh (login via NIM)
        User::factory()->mahasiswa()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi.pratama@student.ac.id',
            'nim_nip' => 'NIM2021001001',
        ]);

        User::factory()->mahasiswa()->create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi.lestari@student.ac.id',
            'nim_nip' => 'NIM2021001002',
        ]);
    }
}
