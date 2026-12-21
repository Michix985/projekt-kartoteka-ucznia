<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edytuj opinię – {{ $uczen->nazwisko }} {{ $uczen->imie }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @include('opinie._form', ['action' => route('opinie.update', $opinia), 'opinia' => $opinia])
            </div>
        </div>
    </div>
</x-app-layout>
