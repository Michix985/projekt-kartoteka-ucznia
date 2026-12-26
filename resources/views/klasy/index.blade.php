<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Klasy</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-komunikat />

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">{{ $sekretariat ? 'Wszystkie klasy' : 'Twoje klasy' }}</h3>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @forelse ($mojeKlasy as $klasa)
                        <a href="{{ route('klasy.show', $klasa) }}"
                           class="block rounded-lg border border-gray-200 p-4 hover:border-indigo-500 hover:shadow">
                            <div class="text-2xl font-bold text-gray-900">{{ $klasa->nazwa }}</div>
                            <div class="text-sm text-gray-600">Liczba uczniów: {{ $klasa->uczniowie_count }}</div>
                        </a>
                    @empty
                        <p class="col-span-full text-gray-500">Brak klas do wyświetlenia.</p>
                    @endforelse
                </div>

                @unless ($sekretariat)
                    <div class="mt-6">
                        @if ($pokazPozostale)
                            <x-link-przycisk href="{{ route('klasy.index') }}">Ukryj pozostałe klasy</x-link-przycisk>
                        @else
                            <x-link-przycisk href="{{ route('klasy.index', ['pozostale' => 1]) }}">Pokaż pozostałe klasy</x-link-przycisk>
                        @endif
                    </div>
                @endunless
            </div>

            @if ($pokazPozostale)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Pozostałe klasy</h3>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @forelse ($pozostaleKlasy as $klasa)
                            <a href="{{ route('klasy.show', $klasa) }}"
                               class="block rounded-lg border border-gray-200 bg-gray-50 p-4 hover:border-gray-400">
                                <div class="text-2xl font-bold text-gray-700">{{ $klasa->nazwa }}</div>
                                <div class="text-sm text-gray-600">Liczba uczniów: {{ $klasa->uczniowie_count }}</div>
                                <div class="mt-2 text-xs font-medium text-amber-700">Tylko odczyt – nie możesz edytować</div>
                            </a>
                        @empty
                            <p class="col-span-full text-gray-500">Nie ma innych klas.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
