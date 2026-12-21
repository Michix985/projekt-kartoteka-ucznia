<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Klasa extends Model
{
    protected $table = 'klasy';
    public $timestamps = false;
    protected $fillable = ['nazwa'];

    public function uczniowie(): HasMany
    {
        return $this->hasMany(Uczen::class, 'id_klasy');
    }

    public function nauczyciele(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'klasa_nauczyciel', 'id_klasy', 'id_nauczyciela');
    }
}
