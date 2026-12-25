<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Opinia extends Model
{
    /**
     * Gotowe formułki z formularza dodawania opinii.
     * Zaznaczone formułki są doklejane na początku pola opinia_w_sprawie
     * (w bazie zapisuje się tylko gotowy tekst).
     */
    public const FORMULKI = [
        'trudnosci' => 'Specyficzne trudności w uczeniu się; ',
        'pomoc' => 'Objęcie pomocą psychologiczno-pedagogiczną; ',
        'dostosowania' => 'Dostosowania wymagań edukacyjnych; ',
    ];

    protected $table = 'opinie';
    public $timestamps = false;
    protected $fillable = ['id_ucznia', 'numer_opinii', 'opinia_w_sprawie', 'data_wydania'];

    protected function casts(): array
    {
        return ['data_wydania' => 'date'];
    }

    public function uczen(): BelongsTo
    {
        return $this->belongsTo(Uczen::class, 'id_ucznia');
    }
}
