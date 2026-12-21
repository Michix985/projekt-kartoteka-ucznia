@php($uczen = $uczen ?? null)
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($uczen)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="imie" value="Imię" />
        <x-text-input id="imie" class="block mt-1 w-full" type="text" name="imie" :value="old('imie', $uczen?->imie)" required autofocus />
        <x-input-error :messages="$errors->get('imie')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="nazwisko" value="Nazwisko" />
        <x-text-input id="nazwisko" class="block mt-1 w-full" type="text" name="nazwisko" :value="old('nazwisko', $uczen?->nazwisko)" required />
        <x-input-error :messages="$errors->get('nazwisko')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="id_klasy" value="Klasa" />
        <select id="id_klasy" name="id_klasy" required
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">— wybierz klasę —</option>
            @foreach ($klasy as $klasa)
                <option value="{{ $klasa->id }}" @selected(old('id_klasy', $uczen?->id_klasy) == $klasa->id)>{{ $klasa->nazwa }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('id_klasy')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="data_urodzenia" value="Data urodzenia" />
        <x-text-input id="data_urodzenia" class="block mt-1 w-full" type="date" name="data_urodzenia"
                      :value="old('data_urodzenia', $uczen?->data_urodzenia?->toDateString())" required />
        <x-input-error :messages="$errors->get('data_urodzenia')" class="mt-2" />
    </div>

    <div class="mt-6 flex items-center gap-4">
        <x-primary-button>Zapisz</x-primary-button>
        <a href="{{ $anuluj }}" class="text-sm text-gray-600 underline">Anuluj</a>
    </div>
</form>
