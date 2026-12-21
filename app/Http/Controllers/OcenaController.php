<?php

namespace App\Http\Controllers;

use App\Models\OcenaUcznia;
use App\Models\Przedmiot;
use App\Models\Uczen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OcenaController extends Controller
{
    public function create(Uczen $uczen): View
    {
        Gate::authorize('zarzadzajDanymi', $uczen);

        return view('oceny.create', ['uczen' => $uczen, 'przedmioty' => $this->przedmioty()]);
    }

    public function store(Request $request, Uczen $uczen): RedirectResponse
    {
        Gate::authorize('zarzadzajDanymi', $uczen);

        $dane = $request->validate($this->reguly());
        $uczen->oceny()->create($dane + ['id_nauczyciela' => $request->user()->id]);

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Dodano ocenę.');
    }

    public function edit(OcenaUcznia $ocena): View
    {
        $uczen = $ocena->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        return view('oceny.edit', ['uczen' => $uczen, 'ocena' => $ocena, 'przedmioty' => $this->przedmioty()]);
    }

    public function update(Request $request, OcenaUcznia $ocena): RedirectResponse
    {
        $uczen = $ocena->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        $ocena->update($request->validate($this->reguly()));

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Zapisano ocenę.');
    }

    public function destroy(OcenaUcznia $ocena): RedirectResponse
    {
        $uczen = $ocena->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        $ocena->delete();

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Usunięto ocenę.');
    }

    private function przedmioty()
    {
        return Przedmiot::orderBy('nazwa_przedmiotu')->get();
    }

    private function reguly(): array
    {
        return [
            'id_przedmiotu' => ['required', 'integer', 'exists:przedmioty,id_przedmiotu'],
            'ocena' => ['required', 'integer', 'between:1,6'],
            'data' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
