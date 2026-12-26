<?php

namespace App\Http\Controllers;

use App\Models\Klasa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KlasaController extends Controller
{
    /**
     * Widok główny. Nauczyciel widzi swoje klasy, a po kliknięciu przycisku
     * także pozostałe (?pozostale=1). Sekretariat od razu widzi wszystkie.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $sekretariat = $user->jestSekretariatem();
        $pokazPozostale = ! $sekretariat && $request->boolean('pozostale');

        $wszystkie = Klasa::withCount('uczniowie')->orderBy('nazwa')->get();
        $mojeId = $sekretariat ? $wszystkie->pluck('id') : $user->klasy()->pluck('klasy.id');

        return view('klasy.index', [
            'sekretariat' => $sekretariat,
            'pokazPozostale' => $pokazPozostale,
            'mojeKlasy' => $wszystkie->whereIn('id', $mojeId),
            'pozostaleKlasy' => $wszystkie->whereNotIn('id', $mojeId),
        ]);
    }

    /** Lista uczniów jednej klasy. */
    public function show(Request $request, Klasa $klasa): View
    {
        $user = $request->user();

        return view('klasy.show', [
            'klasa' => $klasa,
            'uczniowie' => $klasa->uczniowie()->orderBy('nazwisko')->orderBy('imie')->get(),
            'mozeZmieniac' => $user->jestSekretariatem() || $user->uczyKlasy($klasa->id),
        ]);
    }
}
