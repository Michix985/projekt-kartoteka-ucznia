@php($uwaga = $uwaga ?? null)
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($uwaga)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="typ" value="Rodzaj uwagi" />
        <select id="typ" name="typ" required
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">— wybierz —</option>
            <option value="pozytywna" @selected(old('typ', $uwaga?->typ) === 'pozytywna')>Pozytywna</option>
            <option value="negatywna" @selected(old('typ', $uwaga?->typ) === 'negatywna')>Negatywna</option>
        </select>
        <x-input-error :messages="$errors->get('typ')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="opis" value="Opis" />
        <textarea id="opis" name="opis" rows="5" required
                  class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('opis', $uwaga?->opis) }}</textarea>
        <x-input-error :messages="$errors->get('opis')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="data" value="Data" />
        <x-text-input id="data" class="block mt-1 w-full" type="date" name="data"
                      :value="old('data', $uwaga?->data?->toDateString() ?? now()->toDateString())" required />
        <x-input-error :messages="$errors->get('data')" class="mt-2" />
    </div>

    <div class="mt-6 flex items-center gap-4">
        <x-primary-button>Zapisz</x-primary-button>
        <a href="{{ route('uczniowie.show', $uczen) }}" class="text-sm text-gray-600 underline">Anuluj</a>
    </div>
</form>
