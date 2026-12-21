<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabela łącząca – relacja wiele-do-wielu: nauczyciele (users) <-> klasy
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klasa_nauczyciel', function (Blueprint $table) {
            $table->foreignId('id_klasy')->constrained('klasy')->cascadeOnDelete();
            $table->foreignId('id_nauczyciela')->constrained('users')->cascadeOnDelete();
            $table->primary(['id_klasy', 'id_nauczyciela']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klasa_nauczyciel');
    }
};
