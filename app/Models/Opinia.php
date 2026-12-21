<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Opinia extends Model
{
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
