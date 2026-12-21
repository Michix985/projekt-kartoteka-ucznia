<?php

namespace App\Http\Controllers;

use App\Models\Uczen;
use App\Models\Uwaga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UwagaController extends Controller
{
    public function create(Uczen $uczen): View
    {
        Gate::authorize('zarzadzajDanymi', $uczen);

        return view('uwagi.create', compact('uczen'));
    }

    public function store(Request $request, Uczen $uczen): RedirectResponse
    {
        Gate::authorize('zarzadzajDanymi', $uczen);

        $dane = $request->validate($this->reguly());
        $uczen->uwagi()->create($dane + ['id_nauczyciela' => $request->user()->id]);

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Dodano uwagę.');
    }

    public function edit(Uwaga $uwaga): View
    {
        $uczen = $uwaga->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        return view('uwagi.edit', compact('uczen', 'uwaga'));
    }

    public function update(Request $request, Uwaga $uwaga): RedirectResponse
    {
        $uczen = $uwaga->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        $uwaga->update($request->validate($this->reguly()));

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Zapisano uwagę.');
    }

    public function destroy(Uwaga $uwaga): RedirectResponse
    {
        $uczen = $uwaga->uczen;
        Gate::authorize('zarzadzajDanymi', $uczen);

        $uwaga->delete();

        return redirect()->route('uczniowie.show', $uczen)->with('status', 'Usunięto uwagę.');
    }

    private function reguly(): array
    {
        return [
            'typ' => ['required', Rule::in(Uwaga::TYPY)],
            'opis' => ['required', 'string', 'max:1000'],
            'data' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
