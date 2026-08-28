<x-layouts.app title="Manajemen Asdos — Platform Rekrutmen & Manajemen Asisten Dosen">
    <div class="flex min-h-screen flex-col items-center justify-center px-4">
        <div class="w-full max-w-lg text-center">
            {{-- Logo / Brand --}}
            <h1 class="mb-2 text-4xl font-bold text-indigo-600">
                Manajemen Asdos
            </h1>
            <p class="mb-8 text-lg text-gray-600">
                Platform Rekrutmen & Manajemen Tugas Asisten Dosen
            </p>

            {{-- CTA Buttons --}}
            <div class="flex items-center justify-center gap-4">
                <x-button href="{{ route('login') }}" variant="primary">
                    Login
                </x-button>
            </div>
        </div>

        {{-- Footer --}}
        <footer class="absolute bottom-6 text-sm text-gray-400">
            &copy; {{ date('Y') }} Manajemen Asdos. All rights reserved.
        </footer>
    </div>
</x-layouts.app>
