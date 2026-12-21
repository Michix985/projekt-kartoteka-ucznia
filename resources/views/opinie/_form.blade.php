@php($opinia = $opinia ?? null)
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($opinia)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="numer_opinii" value="Numer opinii / orzeczenia" />
        <x-text-input id="numer_opinii" class="block mt-1 w-full" type="text" name="numer_opinii"
                      :value="old('numer_opinii', $opinia?->numer_opinii)" required autofocus />
        <x-input-error :messages="$errors->get('numer_opinii')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="opinia_w_sprawie" value="Opinia w sprawie" />
        <textarea id="opinia_w_sprawie" name="opinia_w_sprawie" rows="5" required
                  class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('opinia_w_sprawie', $opinia?->opinia_w_sprawie) }}</textarea>
        <x-input-error :messages="$errors->get('opinia_w_sprawie')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="data_wydania" value="Data wydania" />
        <x-text-input id="data_wydania" class="block mt-1 w-full" type="date" name="data_wydania"
                      :value="old('data_wydania', $opinia?->data_wydania?->toDateString() ?? now()->toDateString())" required />
        <x-input-error :messages="$errors->get('data_wydania')" class="mt-2" />
    </div>

    <div class="mt-6 flex items-center gap-4">
        <x-primary-button>Zapisz</x-primary-button>
        <a href="{{ route('uczniowie.show', $uczen) }}" class="text-sm text-gray-600 underline">Anuluj</a>
    </div>
</form>
