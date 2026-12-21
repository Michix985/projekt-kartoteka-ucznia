<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Uczen extends Model
{
    protected $table = 'uczniowie';
    public $timestamps = false;
    protected $fillable = ['imie', 'nazwisko', 'id_klasy', 'data_urodzenia'];

    protected function casts(): array
    {
        return ['data_urodzenia' => 'date'];
    }

    /** "Nazwisko Imię" – do wyświetlania na listach. */
    protected function pelneNazwisko(): Attribute
    {
        return Attribute::get(fn () => $this->nazwisko . ' ' . $this->imie);
    }

    public function klasa(): BelongsTo
    {
        return $this->belongsTo(Klasa::class, 'id_klasy');
    }

    public function oceny(): HasMany
    {
        return $this->hasMany(OcenaUcznia::class, 'id_ucznia');
    }

    public function uwagi(): HasMany
    {
        return $this->hasMany(Uwaga::class, 'id_ucznia');
    }

    public function opinie(): HasMany
    {
        return $this->hasMany(Opinia::class, 'id_ucznia');
    }
}
