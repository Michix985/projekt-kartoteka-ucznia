<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Twoje klasy</h2>
    </header>

    <div class="mt-3 text-sm text-gray-700">
        @if ($user->jestSekretariatem())
            <p>
                To konto sekretariatu. Masz dostęp do wszystkich klas i możesz zmieniać dane wszystkich uczniów,
                a także dodawać nowych uczniów.
            </p>
        @else
            @php($klasy = $user->klasy()->orderBy('nazwa')->get())

            @if ($klasy->isEmpty())
                <p>Nie jesteś przypisany do żadnej klasy, więc możesz tylko oglądać dane uczniów.</p>
            @else
                <p>
                    Uczysz w klasach:
                    <span class="font-semibold text-gray-900">{{ $klasy->pluck('nazwa')->implode(', ') }}</span>.
                </p>
                <p class="mt-2 text-gray-600">
                    Tylko uczniom z tych klas możesz dodawać i zmieniać oceny, uwagi oraz opinie.
                    Dane pozostałych uczniów możesz jedynie oglądać. Lista klas została wybrana podczas rejestracji konta.
                </p>
            @endif
        @endif
    </div>
</section>
