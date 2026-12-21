@php($ocena = $ocena ?? null)
<form method="POST" action="{{ $action }}">
    @csrf
    @if ($ocena)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="id_przedmiotu" value="Przedmiot" />
        <select id="id_przedmiotu" name="id_przedmiotu" required
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">— wybierz przedmiot —</option>
            @foreach ($przedmioty as $p)
                <option value="{{ $p->id_przedmiotu }}" @selected(old('id_przedmiotu', $ocena?->id_przedmiotu) == $p->id_przedmiotu)>{{ $p->nazwa_przedmiotu }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('id_przedmiotu')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="ocena" value="Ocena" />
        <select id="ocena" name="ocena" required
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">— wybierz ocenę —</option>
            @foreach (range(1, 6) as $n)
                <option value="{{ $n }}" @selected(old('ocena', $ocena?->ocena) == $n)>{{ $n }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('ocena')" class="mt-2" />
    </div>

    <div class="mt-4">
        <x-input-label for="data" value="Data" />
        <x-text-input id="data" class="block mt-1 w-full" type="date" name="data"
                      :value="old('data', $ocena?->data?->toDateString() ?? now()->toDateString())" required />
        <x-input-error :messages="$errors->get('data')" class="mt-2" />
    </div>

    <div class="mt-6 flex items-center gap-4">
        <x-primary-button>Zapisz</x-primary-button>
        <a href="{{ route('uczniowie.show', $uczen) }}" class="text-sm text-gray-600 underline">Anuluj</a>
    </div>
</form>
