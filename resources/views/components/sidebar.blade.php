@props([
    'items' => [],
])

<aside class="fixed inset-y-0 left-0 z-10 flex w-64 flex-col border-r border-gray-200 bg-white">
    {{-- Logo / Brand --}}
    <div class="flex h-16 items-center border-b border-gray-200 px-6">
        <a href="{{ route('landing') }}" class="text-lg font-semibold text-indigo-600">
            Manajemen Asdos
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-4 py-4">
        <ul class="space-y-1">
            @foreach($items as $item)
                <li>
                    @if($item['active'] ?? false)
                        <a
                            href="{{ $item['href'] ?? '#' }}"
                            class="flex items-center rounded-md bg-indigo-50 px-3 py-2 text-sm font-medium text-indigo-700"
                        >
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span
                            class="flex cursor-not-allowed items-center rounded-md px-3 py-2 text-sm font-medium text-gray-400"
                            title="Segera hadir"
                        >
                            {{ $item['label'] }}
                        </span>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- User info & Logout --}}
    <div class="border-t border-gray-200 p-4">
        <div class="mb-3">
            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role->value }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button type="submit" variant="danger" class="w-full text-center">
                Logout
            </x-button>
        </form>
    </div>
</aside>
