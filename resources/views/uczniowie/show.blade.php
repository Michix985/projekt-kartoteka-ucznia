<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Karta ucznia</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-komunikat />

            <div class="flex gap-4">
                <a href="{{ route('klasy.show', $uczen->klasa) }}" class="text-sm text-gray-600 underline">‹ Klasa {{ $uczen->klasa->nazwa }}</a>
                <a href="{{ route('uczniowie.index') }}" class="text-sm text-gray-600 underline">‹ Lista uczniów</a>
            </div>

            @php($mozeZmieniac = auth()->user()->can('zarzadzajDanymi', $uczen))

            <div class="mt-3 bg-white shadow-sm sm:rounded-lg p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="text-2xl font-semibold text-gray-900">{{ $uczen->nazwisko }} {{ $uczen->imie }}</div>
                    <div class="text-sm text-gray-600">
                        Klasa {{ $uczen->klasa->nazwa }} · ur. {{ $uczen->data_urodzenia->format('d.m.Y') }}
                    </div>
                    @unless ($mozeZmieniac)
                        <div class="mt-1 text-sm text-amber-700">Ten uczeń nie jest w Twojej klasie – dane tylko do odczytu.</div>
                    @endunless
                </div>

                @can('update', $uczen)
                    <div class="flex items-center gap-3">
                        <x-link-przycisk href="{{ route('uczniowie.edit', $uczen) }}">Edytuj dane</x-link-przycisk>
                        <form method="POST" action="{{ route('uczniowie.destroy', $uczen) }}"
                              onsubmit="return confirm('Na pewno usunąć ucznia wraz z jego ocenami, uwagami i opiniami?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:underline">Usuń ucznia</button>
                        </form>
                    </div>
                @endcan
            </div>

            <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- OCENY --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Oceny</h3>
                    <ul class="divide-y text-sm">
                        @forelse ($oceny as $o)
                            <li class="py-2 flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-medium">{{ $o->przedmiot->nazwa_przedmiotu }}</span>
                                    <div class="text-xs text-gray-500">{{ $o->data->format('d.m.Y') }}</div>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-bold">{{ $o->ocena }}</span>
                                    @if ($mozeZmieniac)
                                        <div class="text-xs">
                                            <a href="{{ route('oceny.edit', $o) }}" class="text-indigo-600 hover:underline">edytuj</a>
                                            <form method="POST" action="{{ route('oceny.destroy', $o) }}" class="inline"
                                                  onsubmit="return confirm('Usunąć tę ocenę?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">usuń</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Brak ocen.</li>
                        @endforelse
                    </ul>
                    @if ($mozeZmieniac)
                        <div class="mt-4">
                            <x-link-przycisk href="{{ route('oceny.create', $uczen) }}">+ Dodaj ocenę</x-link-przycisk>
                        </div>
                    @endif
                </div>

                {{-- UWAGI --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Uwagi</h3>
                    <ul class="divide-y text-sm">
                        @forelse ($uwagi as $w)
                            <li class="py-2">
                                <div @class([
                                    'font-medium',
                                    'text-green-700' => $w->typ === 'pozytywna',
                                    'text-red-700' => $w->typ === 'negatywna',
                                ])>
                                    {{ $w->typ === 'pozytywna' ? '(+) Uwaga pozytywna' : '(−) Uwaga negatywna' }}
                                    <span class="text-xs font-normal text-gray-500">· {{ $w->data->format('d.m.Y') }}</span>
                                </div>
                                <div class="mt-1 text-gray-800">{{ $w->opis }}</div>
                                @if ($mozeZmieniac)
                                    <div class="mt-1 text-xs">
                                        <a href="{{ route('uwagi.edit', $w) }}" class="text-indigo-600 hover:underline">edytuj</a>
                                        <form method="POST" action="{{ route('uwagi.destroy', $w) }}" class="inline"
                                              onsubmit="return confirm('Usunąć tę uwagę?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">usuń</button>
                                        </form>
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Brak uwag.</li>
                        @endforelse
                    </ul>
                    @if ($mozeZmieniac)
                        <div class="mt-4">
                            <x-link-przycisk href="{{ route('uwagi.create', $uczen) }}">+ Dodaj uwagę</x-link-przycisk>
                        </div>
                    @endif
                </div>

                {{-- OPINIE --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Opinie i orzeczenia</h3>
                    <ul class="divide-y text-sm">
                        @forelse ($opinie as $op)
                            <li class="py-2">
                                <div class="font-medium">
                                    Nr {{ $op->numer_opinii }}
                                    <span class="text-xs font-normal text-gray-500">· wydana {{ $op->data_wydania->format('d.m.Y') }}</span>
                                </div>
                                <div class="mt-1 text-gray-800"><span class="text-gray-500">W sprawie:</span> {{ $op->opinia_w_sprawie }}</div>
                                @if ($mozeZmieniac)
                                    <div class="mt-1 text-xs">
                                        <a href="{{ route('opinie.edit', $op) }}" class="text-indigo-600 hover:underline">edytuj</a>
                                        <form method="POST" action="{{ route('opinie.destroy', $op) }}" class="inline"
                                              onsubmit="return confirm('Usunąć tę opinię?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">usuń</button>
                                        </form>
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Brak opinii.</li>
                        @endforelse
                    </ul>
                    @if ($mozeZmieniac)
                        <div class="mt-4">
                            <x-link-przycisk href="{{ route('opinie.create', $uczen) }}">+ Dodaj opinię</x-link-przycisk>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
