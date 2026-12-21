<?php

namespace Database\Seeders;

use App\Models\Klasa;
use App\Models\Opinia;
use App\Models\Przedmiot;
use App\Models\Uczen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Słownik przedmiotów (tylko do odczytu w aplikacji) ---
        $przedmioty = [];
        foreach ([
            'Matematyka', 'Język polski', 'Język angielski', 'Fizyka', 'Chemia',
            'Biologia', 'Historia', 'Geografia', 'Informatyka', 'Wychowanie fizyczne',
        ] as $nazwa) {
            $przedmioty[] = Przedmiot::firstOrCreate(['nazwa_przedmiotu' => $nazwa]);
        }

        // --- Klasy ---
        $klasy = [];
        foreach (['1A', '1B', '2A', '2B', '3A', '3B'] as $nazwa) {
            $klasy[$nazwa] = Klasa::firstOrCreate(['nazwa' => $nazwa]);
        }

        // --- Konta ---
        // Hasło sekretariatu można ustawić w .env: SEKRETARIAT_HASLO=...
        // (na serwerze uczelni ustaw własne, nie zostawiaj "password").
        User::updateOrCreate(
            ['email' => 'sekretariat@szkola.test'],
            [
                'name' => 'Sekretariat',
                'password' => Hash::make(env('SEKRETARIAT_HASLO', 'password')),
                'rola' => User::ROLA_SEKRETARIAT,
            ]
        );

        $anna = User::updateOrCreate(
            ['email' => 'anna.nowak@szkola.test'],
            ['name' => 'Anna Nowak', 'password' => Hash::make('password'), 'rola' => User::ROLA_NAUCZYCIEL]
        );
        $piotr = User::updateOrCreate(
            ['email' => 'piotr.zielinski@szkola.test'],
            ['name' => 'Piotr Zieliński', 'password' => Hash::make('password'), 'rola' => User::ROLA_NAUCZYCIEL]
        );

        // Relacja wiele-do-wielu: klasa 2B ma dwóch nauczycieli, każdy uczy kilku klas
        $anna->klasy()->sync([$klasy['3A']->id, $klasy['3B']->id, $klasy['2B']->id]);
        $piotr->klasy()->sync([$klasy['1A']->id, $klasy['1B']->id, $klasy['2A']->id, $klasy['2B']->id]);

        // --- Przykładowi uczniowie (dane wymyślone, testowe) ---
        $uczniowie = [
            ['Jan', 'Kowalski', '3A', '2010-03-12'],
            ['Anna', 'Nowak', '3A', '2010-07-04'],
            ['Piotr', 'Wiśniewski', '2B', '2011-01-23'],
            ['Maria', 'Zielińska', '2B', '2011-09-15'],
            ['Adam', 'Lewandowski', '1B', '2012-05-30'],
            ['Zofia', 'Kamińska', '1A', '2012-11-02'],
            ['Tomasz', 'Dąbrowski', '3B', '2010-02-19'],
            ['Julia', 'Wójcik', '3B', '2010-12-08'],
            ['Kacper', 'Szymański', '2A', '2011-06-27'],
            ['Natalia', 'Woźniak', '2A', '2011-04-11'],
            ['Michał', 'Kozłowski', '1A', '2012-08-16'],
            ['Alicja', 'Jankowska', '1B', '2012-03-09'],
        ];

        foreach ($uczniowie as [$imie, $nazwisko, $klasa, $dataUr]) {
            $uczen = Uczen::firstOrCreate(
                ['imie' => $imie, 'nazwisko' => $nazwisko],
                ['id_klasy' => $klasy[$klasa]->id, 'data_urodzenia' => $dataUr]
            );

            if (! $uczen->wasRecentlyCreated) {
                continue; // nie dubluj ocen przy ponownym seedowaniu
            }

            $nauczyciel = $klasy[$klasa]->nauczyciele()->first();

            // kilka losowych ocen z różnych przedmiotów
            foreach (collect($przedmioty)->random(4) as $przedmiot) {
                $uczen->oceny()->create([
                    'id_przedmiotu' => $przedmiot->id_przedmiotu,
                    'id_nauczyciela' => $nauczyciel?->id,
                    'ocena' => random_int(2, 6),
                    'data' => now()->subDays(random_int(1, 90))->toDateString(),
                ]);
            }
        }

        // --- Przykładowe uwagi i opinie ---
        $kowalski = Uczen::where('nazwisko', 'Kowalski')->where('imie', 'Jan')->first();
        if ($kowalski && $kowalski->uwagi()->count() === 0) {
            $kowalski->uwagi()->create([
                'id_nauczyciela' => $anna->id,
                'typ' => 'pozytywna',
                'opis' => 'Pomoc kolegom w przygotowaniu do sprawdzianu.',
                'data' => now()->subDays(10)->toDateString(),
            ]);
            $kowalski->uwagi()->create([
                'id_nauczyciela' => $anna->id,
                'typ' => 'negatywna',
                'opis' => 'Brak pracy domowej z matematyki.',
                'data' => now()->subDays(3)->toDateString(),
            ]);
        }

        if ($kowalski) {
            Opinia::firstOrCreate(
                ['numer_opinii' => 'PPP-2025/012'],
                [
                    'id_ucznia' => $kowalski->id,
                    'opinia_w_sprawie' => 'Dostosowanie wymagań edukacyjnych do możliwości ucznia.',
                    'data_wydania' => '2025-05-12',
                ]
            );
        }
    }
}
