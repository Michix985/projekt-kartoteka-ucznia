<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Przedmiot extends Model
{
    protected $table = 'przedmioty';
    protected $primaryKey = 'id_przedmiotu';
    public $timestamps = false;
    protected $fillable = ['nazwa_przedmiotu'];
}
