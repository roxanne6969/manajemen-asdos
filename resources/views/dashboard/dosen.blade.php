@php
    $sidebarItems = [
        ['label' => 'Dashboard', 'href' => route('dosen.home'), 'active' => true],
        ['label' => 'Lowongan Asdos', 'href' => '#'],
        ['label' => 'Seleksi Pendaftar', 'href' => '#'],
        ['label' => 'Logbook Asdos', 'href' => '#'],
        ['label' => 'Rekap Nilai', 'href' => '#'],
    ];
@endphp

<x-layouts.dashboard :title="'Dashboard Dosen'" :sidebar-items="$sidebarItems">
    <div>
        <h2 class="mb-2 text-2xl font-bold text-gray-900">
            Selamat datang, {{ Auth::user()->name }}
        </h2>
        <p class="text-gray-600">
            Anda login sebagai <span class="font-medium capitalize text-indigo-600">{{ Auth::user()->role->value }}</span>
        </p>
    </div>
</x-layouts.dashboard>
