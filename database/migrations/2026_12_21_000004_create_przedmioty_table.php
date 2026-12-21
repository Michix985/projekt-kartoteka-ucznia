<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Słownik przedmiotów – wypełniany seederem, aplikacja go nie modyfikuje
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('przedmioty', function (Blueprint $table) {
            $table->id('id_przedmiotu');
            $table->string('nazwa_przedmiotu')->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('przedmioty');
    }
};
