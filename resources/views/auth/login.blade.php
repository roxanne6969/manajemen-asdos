<x-layouts.app title="Login — Manajemen Asdos">
    <div class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-8 shadow-sm">
            <h1 class="mb-6 text-center text-2xl font-bold text-gray-900">Login</h1>

            @if(session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <x-input
                    label="NIM/NIP atau Email"
                    name="identifier"
                    type="text"
                    placeholder="Masukkan NIM/NIP atau email"
                    required
                />
                <p class="-mt-3 mb-4 text-xs text-gray-500">
                    Mahasiswa/Dosen: gunakan NIM/NIP. Admin: gunakan email.
                </p>

                <x-input
                    label="Password"
                    name="password"
                    type="password"
                    placeholder="Masukkan password"
                    required
                />

                <div class="mb-4 flex items-center">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >
                    <label for="remember" class="ml-2 text-sm text-gray-600">Ingat saya</label>
                </div>

                <x-button type="submit" class="w-full text-center">
                    Login
                </x-button>
            </form>

        </div>
    </div>
</x-layouts.app>
