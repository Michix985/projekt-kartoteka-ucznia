<?php

namespace App\Policies;

use App\Models\Uczen;
use App\Models\User;

/**
 * Uprawnienia:
 *  - sekretariat: wszystko (w tym dodawanie i edycja uczniów),
 *  - nauczyciel: widzi wszystkich uczniów, ale oceny/uwagi/opinie zmienia
 *    tylko uczniom z klas, które uczy.
 */
class UczenPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Uczen $uczen): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->jestSekretariatem();
    }

    public function update(User $user, Uczen $uczen): bool
    {
        return $user->jestSekretariatem();
    }

    public function delete(User $user, Uczen $uczen): bool
    {
        return $user->jestSekretariatem();
    }

    /** Dodawanie/edycja/usuwanie ocen, uwag i opinii ucznia. */
    public function zarzadzajDanymi(User $user, Uczen $uczen): bool
    {
        return $user->jestSekretariatem() || $user->uczyKlasy($uczen->id_klasy);
    }
}
