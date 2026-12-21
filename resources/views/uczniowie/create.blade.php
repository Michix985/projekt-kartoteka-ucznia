<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dodaj ucznia</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @include('uczniowie._form', [
                    'action' => route('uczniowie.store'),
                    'anuluj' => route('uczniowie.index'),
                ])
            </div>
        </div>
    </div>
</x-app-layout>
