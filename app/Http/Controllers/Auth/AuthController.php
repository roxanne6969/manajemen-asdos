<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login. Mendukung login via NIM/NIP (mahasiswa/dosen) atau email (admin).
     * Deteksi otomatis berdasarkan format identifier yang dimasukkan.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identifier = $request->input('identifier');
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Tentukan field kredensial berdasarkan format identifier.
        // Jika mengandung '@' → login sebagai email (untuk admin).
        // Selain itu → login sebagai NIM/NIP (untuk mahasiswa/dosen).
        $credentials = str_contains($identifier, '@')
            ? ['email' => $identifier, 'password' => $password]
            : ['nim_nip' => $identifier, 'password' => $password];

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            return redirect()->intended(route($user->homeRouteName()));
        }

        // Pesan error generik — tidak membocorkan field mana yang salah.
        return back()->withErrors([
            'identifier' => 'Kredensial tidak valid.',
        ])->onlyInput('identifier');
    }

    /**
     * Tampilkan halaman registrasi.
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi. NIM/NIP wajib untuk mahasiswa/dosen, email opsional.
     * Admin tidak bisa self-register.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nim_nip' => ['required', 'string', 'max:50', 'unique:users,nim_nip'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', new Enum(UserRole::class)],
        ]);

        // Cegah registrasi mandiri sebagai admin.
        if ($validated['role'] === UserRole::Admin->value) {
            return back()->withErrors([
                'role' => 'Registrasi sebagai Admin tidak diperbolehkan.',
            ]);
        }

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->homeRouteName());
    }

    /**
     * Proses logout dan hapus sesi.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
