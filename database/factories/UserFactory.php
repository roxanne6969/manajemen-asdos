<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Password default yang digunakan factory.
     */
    protected static ?string $password;

    /**
     * State default model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::Mahasiswa,
            'nim_nip' => fake()->unique()->numerify('##########'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Email belum diverifikasi.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Buat user admin. Admin tidak punya NIM/NIP.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Admin,
            'nim_nip' => null,
        ]);
    }

    /**
     * Buat user dosen dengan NIP unik.
     */
    public function dosen(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Dosen,
            'nim_nip' => fake()->unique()->numerify('NIP##########'),
        ]);
    }

    /**
     * Buat user mahasiswa dengan NIM unik.
     */
    public function mahasiswa(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Mahasiswa,
            'nim_nip' => fake()->unique()->numerify('NIM##########'),
        ]);
    }
}
