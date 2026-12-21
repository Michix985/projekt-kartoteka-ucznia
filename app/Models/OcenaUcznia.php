<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OcenaUcznia extends Model
{
    protected $table = 'oceny_ucznia';
    public $timestamps = false;
    protected $fillable = ['id_ucznia', 'id_przedmiotu', 'id_nauczyciela', 'ocena', 'data'];

    protected function casts(): array
    {
        return ['data' => 'date'];
    }

    public function uczen(): BelongsTo
    {
        return $this->belongsTo(Uczen::class, 'id_ucznia');
    }

    /** Tłumaczy id_przedmiotu na nazwę przedmiotu (słownik). */
    public function przedmiot(): BelongsTo
    {
        return $this->belongsTo(Przedmiot::class, 'id_przedmiotu', 'id_przedmiotu');
    }

    public function nauczyciel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_nauczyciela');
    }
}
