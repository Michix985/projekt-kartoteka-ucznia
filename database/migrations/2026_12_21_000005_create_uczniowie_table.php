<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uczniowie', function (Blueprint $table) {
            $table->id();
            $table->string('imie');
            $table->string('nazwisko');
            $table->foreignId('id_klasy')->constrained('klasy');
            $table->date('data_urodzenia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uczniowie');
    }
};
