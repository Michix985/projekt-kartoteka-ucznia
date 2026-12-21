<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edytuj ocenę – {{ $uczen->nazwisko }} {{ $uczen->imie }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @include('oceny._form', ['action' => route('oceny.update', $ocena), 'ocena' => $ocena])
            </div>
        </div>
    </div>
</x-app-layout>
