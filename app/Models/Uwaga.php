<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Uwaga extends Model
{
    public const TYPY = ['pozytywna', 'negatywna'];

    protected $table = 'uwagi';
    public $timestamps = false;
    protected $fillable = ['id_ucznia', 'id_nauczyciela', 'typ', 'opis', 'data'];

    protected function casts(): array
    {
        return ['data' => 'date'];
    }

    public function uczen(): BelongsTo
    {
        return $this->belongsTo(Uczen::class, 'id_ucznia');
    }

    public function nauczyciel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_nauczyciela');
    }
}
