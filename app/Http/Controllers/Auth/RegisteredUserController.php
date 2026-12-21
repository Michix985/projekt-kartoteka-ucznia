<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Klasa;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /** Formularz rejestracji nauczyciela (z listą klas do zaznaczenia). */
    public function create(): View
    {
        return view('auth.register', ['klasy' => Klasa::orderBy('nazwa')->get()]);
    }

    /**
     * Rejestracja zawsze zakłada konto nauczyciela (rola domyślna w bazie).
     * Konto sekretariatu powstaje wyłącznie w seederze.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'klasy' => ['required', 'array', 'min:1'],
            'klasy.*' => ['integer', 'exists:klasy,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // zapis do tabeli łączącej klasa_nauczyciel
        $user->klasy()->sync($request->klasy);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
