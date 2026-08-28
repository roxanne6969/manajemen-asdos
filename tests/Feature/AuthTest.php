<?php

use App\Models\User;

// === Halaman Publik ===

test('halaman landing bisa diakses', function () {
    $this->get('/')->assertOk();
});

test('halaman login bisa diakses oleh guest', function () {
    $this->get('/login')->assertOk();
});

test('halaman register bisa diakses oleh guest', function () {
    $this->get('/register')->assertOk();
});

// === Registrasi ===

test('mahasiswa bisa register dengan NIM tanpa email', function () {
    $this->post('/register', [
        'name' => 'Test Mahasiswa',
        'nim_nip' => 'NIM2024999001',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'mahasiswa',
    ])->assertRedirect(route('mahasiswa.home'));

    $this->assertDatabaseHas('users', [
        'nim_nip' => 'NIM2024999001',
        'role' => 'mahasiswa',
        'email' => null,
    ]);

    $this->assertAuthenticated();
});

test('dosen bisa register dengan NIP dan email opsional', function () {
    $this->post('/register', [
        'name' => 'Test Dosen',
        'nim_nip' => 'NIP202499001',
        'email' => 'dosen@optional.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'dosen',
    ])->assertRedirect(route('dosen.home'));

    $this->assertDatabaseHas('users', [
        'nim_nip' => 'NIP202499001',
        'role' => 'dosen',
        'email' => 'dosen@optional.com',
    ]);
});

test('registrasi gagal jika nim_nip kosong untuk mahasiswa', function () {
    $this->post('/register', [
        'name' => 'No NIM',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'mahasiswa',
    ])->assertSessionHasErrors('nim_nip');

    $this->assertGuest();
});

test('registrasi gagal jika nim_nip kosong untuk dosen', function () {
    $this->post('/register', [
        'name' => 'No NIP',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'dosen',
    ])->assertSessionHasErrors('nim_nip');

    $this->assertGuest();
});

test('registrasi ditolak jika nim_nip sudah dipakai', function () {
    User::factory()->mahasiswa()->create([
        'nim_nip' => 'NIM2024DUPLIKAT',
    ]);

    $this->post('/register', [
        'name' => 'Duplikat NIM',
        'nim_nip' => 'NIM2024DUPLIKAT',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'mahasiswa',
    ])->assertSessionHasErrors('nim_nip');
});

test('tidak bisa register sebagai admin', function () {
    $this->post('/register', [
        'name' => 'Hacker Admin',
        'nim_nip' => 'NIM9999',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ])->assertSessionHasErrors('role');

    $this->assertDatabaseMissing('users', [
        'nim_nip' => 'NIM9999',
    ]);
});

// === Login ===

test('mahasiswa bisa login pakai NIM dan password', function () {
    $mahasiswa = User::factory()->mahasiswa()->create([
        'nim_nip' => 'NIM2024LOGIN01',
    ]);

    $this->post('/login', [
        'identifier' => 'NIM2024LOGIN01',
        'password' => 'password',
    ])->assertRedirect(route('mahasiswa.home'));

    $this->assertAuthenticatedAs($mahasiswa);
});

test('dosen bisa login pakai NIP dan password', function () {
    $dosen = User::factory()->dosen()->create([
        'nim_nip' => 'NIP2024LOGIN01',
    ]);

    $this->post('/login', [
        'identifier' => 'NIP2024LOGIN01',
        'password' => 'password',
    ])->assertRedirect(route('dosen.home'));

    $this->assertAuthenticatedAs($dosen);
});

test('admin bisa login pakai email dan password', function () {
    User::factory()->admin()->create([
        'email' => 'admin@test.com',
        'password' => 'password123',
    ]);

    $this->post('/login', [
        'identifier' => 'admin@test.com',
        'password' => 'password123',
    ])->assertRedirect(route('admin.home'));

    $this->assertAuthenticated();
});

test('login gagal dengan pesan error generik saat NIM/NIP salah', function () {
    User::factory()->mahasiswa()->create([
        'nim_nip' => 'NIM2024VALID',
    ]);

    $response = $this->post('/login', [
        'identifier' => 'NIM2024SALAH',
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('identifier');
    $this->assertGuest();

    // Pastikan pesan error generik, bukan spesifik
    $errors = session('errors');
    expect($errors->first('identifier'))->toBe('Kredensial tidak valid.');
});

test('login gagal dengan pesan error generik saat password salah', function () {
    User::factory()->mahasiswa()->create([
        'nim_nip' => 'NIM2024PWSALAH',
    ]);

    $response = $this->post('/login', [
        'identifier' => 'NIM2024PWSALAH',
        'password' => 'wrongpassword',
    ]);

    $response->assertSessionHasErrors('identifier');
    $this->assertGuest();

    $errors = session('errors');
    expect($errors->first('identifier'))->toBe('Kredensial tidak valid.');
});

// === Logout ===

test('user bisa logout', function () {
    $user = User::factory()->mahasiswa()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect(route('landing'));

    $this->assertGuest();
});

// === Dashboard ===

test('halaman home menampilkan nama dan role user', function () {
    $user = User::factory()->mahasiswa()->create([
        'name' => 'Andi Pratama',
    ]);

    $this->actingAs($user)
        ->get('/mahasiswa/home')
        ->assertOk()
        ->assertSeeText('Andi Pratama')
        ->assertSeeText('mahasiswa');
});

test('halaman admin menampilkan nama admin', function () {
    $admin = User::factory()->admin()->create([
        'name' => 'Super Admin',
    ]);

    $this->actingAs($admin)
        ->get('/admin/home')
        ->assertOk()
        ->assertSeeText('Super Admin');
});

test('halaman dosen menampilkan nama dosen', function () {
    $dosen = User::factory()->dosen()->create([
        'name' => 'Dr. Test',
    ]);

    $this->actingAs($dosen)
        ->get('/dosen/home')
        ->assertOk()
        ->assertSeeText('Dr. Test');
});

// === Proteksi Route ===

test('user yang belum login tidak bisa akses dashboard', function () {
    $this->get('/admin/home')->assertRedirect('/login');
    $this->get('/dosen/home')->assertRedirect('/login');
    $this->get('/mahasiswa/home')->assertRedirect('/login');
});

test('mahasiswa tidak bisa akses halaman admin', function () {
    $mahasiswa = User::factory()->mahasiswa()->create();

    $this->actingAs($mahasiswa)
        ->get('/admin/home')
        ->assertRedirect(route('mahasiswa.home'));
});

test('mahasiswa tidak bisa akses halaman dosen', function () {
    $mahasiswa = User::factory()->mahasiswa()->create();

    $this->actingAs($mahasiswa)
        ->get('/dosen/home')
        ->assertRedirect(route('mahasiswa.home'));
});

test('dosen tidak bisa akses halaman admin', function () {
    $dosen = User::factory()->dosen()->create();

    $this->actingAs($dosen)
        ->get('/admin/home')
        ->assertRedirect(route('dosen.home'));
});

test('admin tidak bisa akses halaman mahasiswa', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/mahasiswa/home')
        ->assertRedirect(route('admin.home'));
});

// === Guest Middleware ===

test('user yang sudah login diarahkan dari halaman login', function () {
    $user = User::factory()->mahasiswa()->create();

    $this->actingAs($user)
        ->get('/login')
        ->assertRedirect(route('mahasiswa.home'));
});

test('user yang sudah login diarahkan dari halaman register', function () {
    $user = User::factory()->dosen()->create();

    $this->actingAs($user)
        ->get('/register')
        ->assertRedirect(route('dosen.home'));
});
