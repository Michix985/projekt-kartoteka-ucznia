<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLA_NAUCZYCIEL = 'nauczyciel';
    public const ROLA_SEKRETARIAT = 'sekretariat';

    protected $fillable = [
        'name',
        'email',
        'password',
        'rola',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Klasy, które uczy nauczyciel (relacja wiele-do-wielu). */
    public function klasy(): BelongsToMany
    {
        return $this->belongsToMany(Klasa::class, 'klasa_nauczyciel', 'id_nauczyciela', 'id_klasy');
    }

    public function jestSekretariatem(): bool
    {
        return $this->rola === self::ROLA_SEKRETARIAT;
    }

    public function uczyKlasy(int $idKlasy): bool
    {
        return $this->klasy()->where('klasy.id', $idKlasy)->exists();
    }
}
