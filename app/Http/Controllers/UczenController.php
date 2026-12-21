<?php

namespace App\Http\Controllers;

use App\Models\Klasa;
use App\Models\Uczen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UczenController extends Controller
{
    /** Lista wszystkich uczniów z wyszukiwarką (nazwisko, imię, klasa). */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $uczniowie = Uczen::with('klasa')
            ->when($q !== '', function ($query) use ($q) {
                $wzor = '%' . $q . '%';
                $query->where(function ($w) use ($wzor) {
                    $w->where('nazwisko', 'ilike', $wzor)
                        ->orWhere('imie', 'ilike', $wzor)
                        ->orWhereHas('klasa', fn ($k) => $k->where('nazwa', 'ilike', $wzor));
                });
            })
            ->orderBy('nazwisko')
            ->orderBy('imie')
            ->paginate(15)
            ->withQueryString();

        $user = $request->user();
        // null = sekretariat (może wszystko); tablica = id klas nauczyciela
        $mojeKlasy = $user->jestSekretariatem() ? null : $user->klasy()->pluck('klasy.id')->all();

        return view('uczniowie.index', compact('uczniowie', 'q', 'mojeKlasy'));
    }

    public function show(Uczen $uczen): View
    {
        $uczen->load('klasa');
        $oceny = $uczen->oceny()->with('przedmiot')->orderByDesc('data')->orderByDesc('id')->get();
        $uwagi = $uczen->uwagi()->orderByDesc('data')->orderByDesc('id')->get();
        $opinie = $uczen->opinie()->orderByDesc('data_wydania')->orderByDesc('id')->get();

        return view('uczniowie.show', compact('uczen', 'oceny', 'uwagi', 'opinie'));
    }

    public function create(): View
    {
        Gate::authorize('create', Uczen::class);

        return view('uczniowie.create', ['klasy' => Klasa::orderBy('nazwa')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Uczen::class);

        $uczen = Uczen::create($request->validate($this->reguly()));

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Dodano ucznia.');
    }

    public function edit(Uczen $uczen): View
    {
        Gate::authorize('update', $uczen);

        return view('uczniowie.edit', ['uczen' => $uczen, 'klasy' => Klasa::orderBy('nazwa')->get()]);
    }

    public function update(Request $request, Uczen $uczen): RedirectResponse
    {
        Gate::authorize('update', $uczen);

        $uczen->update($request->validate($this->reguly()));

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Zapisano dane ucznia.');
    }

    public function destroy(Uczen $uczen): RedirectResponse
    {
        Gate::authorize('delete', $uczen);

        $uczen->delete();

        return redirect()->route('uczniowie.index')->with('status', 'Usunięto ucznia.');
    }

    private function reguly(): array
    {
        return [
            'imie' => ['required', 'string', 'max:100'],
            'nazwisko' => ['required', 'string', 'max:100'],
            'id_klasy' => ['required', 'integer', 'exists:klasy,id'],
            'data_urodzenia' => ['required', 'date', 'before:today'],
        ];
    }
}
