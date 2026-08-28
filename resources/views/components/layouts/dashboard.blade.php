<x-layouts.app :title="$title ?? 'Dashboard'">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <x-sidebar :items="$sidebarItems ?? []" />

        {{-- Main content --}}
        <main class="ml-64 flex-1 p-8">
            {{ $slot }}
        </main>
    </div>
</x-layouts.app>
