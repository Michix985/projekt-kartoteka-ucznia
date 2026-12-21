<?php

use App\Http\Controllers\OcenaController;
use App\Http\Controllers\OpiniaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UczenController;
use App\Http\Controllers\UwagaController;
use Illuminate\Support\Facades\Route;

// Strona główna: niezalogowany trafi na logowanie (middleware auth), zalogowany na listę uczniów
Route::redirect('/', '/uczniowie');

Route::middleware('auth')->group(function () {
    // Breeze po zalogowaniu przekierowuje na 'dashboard' – kierujemy na listę uczniów
    Route::get('/dashboard', fn () => redirect()->route('uczniowie.index'))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Uczniowie: lista, karta, dodawanie/edycja/usuwanie (te trzy tylko sekretariat – patrz UczenPolicy)
    Route::resource('uczniowie', UczenController::class)->parameters(['uczniowie' => 'uczen']);

    // Oceny, uwagi i opinie ucznia: dodawanie pod /uczniowie/{uczen}/..., edycja i usuwanie pod /oceny/{ocena} itd.
    $powiazane = [
        'oceny' => [OcenaController::class, 'ocena'],
        'uwagi' => [UwagaController::class, 'uwaga'],
        'opinie' => [OpiniaController::class, 'opinia'],
    ];

    foreach ($powiazane as $nazwa => [$kontroler, $parametr]) {
        Route::get('/uczniowie/{uczen}/' . $nazwa . '/create', [$kontroler, 'create'])->name($nazwa . '.create');
        Route::post('/uczniowie/{uczen}/' . $nazwa, [$kontroler, 'store'])->name($nazwa . '.store');
        Route::get('/' . $nazwa . '/{' . $parametr . '}/edit', [$kontroler, 'edit'])->name($nazwa . '.edit');
        Route::put('/' . $nazwa . '/{' . $parametr . '}', [$kontroler, 'update'])->name($nazwa . '.update');
        Route::delete('/' . $nazwa . '/{' . $parametr . '}', [$kontroler, 'destroy'])->name($nazwa . '.destroy');
    }
});

require __DIR__ . '/auth.php';
