<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Lista uczniów</h2>
            @can('create', App\Models\Uczen::class)
                <x-link-przycisk href="{{ route('uczniowie.create') }}">+ Dodaj ucznia</x-link-przycisk>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-komunikat />

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('uczniowie.index') }}" class="mb-4 flex flex-col sm:flex-row gap-2">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Szukaj ucznia (nazwisko, imię, klasa)"
                           class="w-full sm:w-96 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <x-primary-button>Szukaj</x-primary-button>
                    @if ($q !== '')
                        <a href="{{ route('uczniowie.index') }}" class="inline-flex items-center px-3 text-sm text-gray-600 underline">Wyczyść</a>
                    @endif
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-left text-gray-700">
                                <th class="px-3 py-2">Nazwisko i imię</th>
                                <th class="px-3 py-2">Klasa</th>
                                <th class="px-3 py-2">Twoje uprawnienia</th>
                                <th class="px-3 py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($uczniowie as $u)
                                @php($mozeZmieniac = $mojeKlasy === null || in_array($u->id_klasy, $mojeKlasy))
                                <tr class="border-b">
                                    <td class="px-3 py-2">{{ $u->nazwisko }} {{ $u->imie }}</td>
                                    <td class="px-3 py-2">{{ $u->klasa->nazwa }}</td>
                                    <td class="px-3 py-2">
                                        @if ($mozeZmieniac)
                                            <span class="text-green-700">odczyt i zmiany</span>
                                        @else
                                            <span class="text-gray-500">tylko odczyt</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-right">
                                        <x-link-przycisk href="{{ route('uczniowie.show', $u) }}">Otwórz kartę</x-link-przycisk>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-6 text-center text-gray-500">Brak uczniów spełniających kryteria.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $uczniowie->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
