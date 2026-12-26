<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Klasa {{ $klasa->nazwa }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-komunikat />

            <a href="{{ route('klasy.index') }}" class="text-sm text-gray-600 underline">‹ Lista klas</a>

            <div @class([
                'mt-3 rounded-md px-4 py-3 text-sm',
                'bg-green-100 text-green-800' => $mozeZmieniac,
                'bg-amber-100 text-amber-800' => ! $mozeZmieniac,
            ])>
                @if ($mozeZmieniac)
                    Możesz przeglądać i zmieniać dane uczniów tej klasy.
                @else
                    Nie uczysz tej klasy – dane jej uczniów możesz tylko przeglądać.
                @endif
            </div>

            <div class="mt-3 bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left text-gray-700">
                            <th class="px-3 py-2">Nazwisko i imię</th>
                            <th class="px-3 py-2">Data urodzenia</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($uczniowie as $u)
                            <tr class="border-b">
                                <td class="px-3 py-2">{{ $u->nazwisko }} {{ $u->imie }}</td>
                                <td class="px-3 py-2">{{ $u->data_urodzenia->format('d.m.Y') }}</td>
                                <td class="px-3 py-2 text-right">
                                    <x-link-przycisk href="{{ route('uczniowie.show', $u) }}">Otwórz kartę</x-link-przycisk>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-6 text-center text-gray-500">W tej klasie nie ma jeszcze uczniów.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
