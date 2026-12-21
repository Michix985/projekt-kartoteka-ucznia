<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oceny_ucznia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_ucznia')->constrained('uczniowie')->cascadeOnDelete();
            $table->foreignId('id_przedmiotu')->constrained('przedmioty', 'id_przedmiotu');
            $table->foreignId('id_nauczyciela')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('ocena');
            $table->date('data');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oceny_ucznia');
    }
};
