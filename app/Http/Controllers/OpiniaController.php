<?php

namespace App\Http\Controllers;

use App\Models\Opinia;
use App\Models\Uczen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OpiniaController extends Controller
{
    public function create(Uczen $uczen): View
    {
        Gate::authorize('zarzadzajDanymi', $uczen);

        return view('opinie.create', compact('uczen'));
    }

    public function store(Request $request, Uczen $uczen): RedirectResponse
    {
        Gate::authorize('zarzadzajDanymi', $uczen);

        $dane = $request->validate($this->reguly());

        // zaznaczone formułki (w stałej kolejności) + tekst wpisany ręcznie
        $formulki = collect(Opinia::FORMULKI)
            ->only($request->input('formulki', []))
            ->implode('');

        $uczen->opinie()->create([
            'numer_opinii' => $dane['numer_opinii'],
            'opinia_w_sprawie' => $formulki . trim($dane['opinia_w_sprawie'] ?? ''),
            'data_wydania' => $dane['data_wydania'],
        ]);

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Dodano opinię.');
    }

    public function edit(Opinia $opinia): View
    {
        $uczen = $opinia->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        return view('opinie.edit', compact('uczen', 'opinia'));
    }

    public function update(Request $request, Opinia $opinia): RedirectResponse
    {
        $uczen = $opinia->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        $opinia->update($request->validate($this->reguly($opinia)));

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Zapisano opinię.');
    }

    public function destroy(Opinia $opinia): RedirectResponse
    {
        $uczen = $opinia->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        $opinia->delete();

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Usunięto opinię.');
    }

    private function reguly(?Opinia $opinia = null): array
    {
        return [
            'numer_opinii' => [
                'required', 'string', 'max:50',
                Rule::unique('opinie', 'numer_opinii')->ignore($opinia?->id),
            ],
            // tekst jest wymagany, chyba że zaznaczono choć jedną formułkę (tylko przy dodawaniu)
            'opinia_w_sprawie' => ['required_without:formulki', 'nullable', 'string', 'max:2000'],
            'formulki' => ['nullable', 'array'],
            'formulki.*' => [Rule::in(array_keys(Opinia::FORMULKI))],
            'data_wydania' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
