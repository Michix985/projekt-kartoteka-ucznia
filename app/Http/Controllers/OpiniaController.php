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

        $uczen->opinie()->create($request->validate($this->reguly()));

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
            'opinia_w_sprawie' => ['required', 'string', 'max:2000'],
            'data_wydania' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
