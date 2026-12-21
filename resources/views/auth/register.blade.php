<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4 text-sm text-gray-600">
            Rejestracja konta nauczyciela. Zaznacz klasy, które uczysz – tylko w nich będziesz mógł zmieniać dane uczniów.
        </div>

        <!-- Imię i nazwisko -->
        <div>
            <x-input-label for="name" value="Imię i nazwisko" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- E-mail -->
        <div class="mt-4">
            <x-input-label for="email" value="Adres e-mail" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Klasy -->
        <div class="mt-4">
            <x-input-label value="Klasy, które uczysz" />
            <div class="mt-2 grid grid-cols-3 gap-2">
                @foreach ($klasy as $klasa)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="klasy[]" value="{{ $klasa->id }}"
                               @checked(in_array($klasa->id, old('klasy', [])))
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ms-2 text-sm text-gray-600">{{ $klasa->nazwa }}</span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('klasy')" class="mt-2" />
            <x-input-error :messages="$errors->get('klasy.*')" class="mt-2" />
        </div>

        <!-- Hasło -->
        <div class="mt-4">
            <x-input-label for="password" value="Hasło" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Powtórz hasło -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Powtórz hasło" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                Masz już konto?
            </a>

            <x-primary-button class="ms-4">
                Zarejestruj się
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
