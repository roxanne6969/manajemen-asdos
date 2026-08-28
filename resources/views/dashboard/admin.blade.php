@php
    $sidebarItems = [
        ['label' => 'Dashboard', 'href' => route('admin.home'), 'active' => true],
        ['label' => 'Kelola Lowongan', 'href' => '#'],
        ['label' => 'Seleksi Asdos', 'href' => '#'],
        ['label' => 'Manajemen User', 'href' => '#'],
        ['label' => 'Rekap & Laporan', 'href' => '#'],
    ];
@endphp

<x-layouts.dashboard :title="'Dashboard Admin'" :sidebar-items="$sidebarItems">
    <div>
        <h2 class="mb-2 text-2xl font-bold text-gray-900">
            Selamat datang, {{ Auth::user()->name }}
        </h2>
        <p class="text-gray-600">
            Anda login sebagai <span class="font-medium capitalize text-indigo-600">{{ Auth::user()->role->value }}</span>
        </p>
    </div>
</x-layouts.dashboard>
