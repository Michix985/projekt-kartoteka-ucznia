<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uwagi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_ucznia')->constrained('uczniowie')->cascadeOnDelete();
            $table->foreignId('id_nauczyciela')->nullable()->constrained('users')->nullOnDelete();
            $table->string('typ'); // 'pozytywna' albo 'negatywna'
            $table->text('opis');
            $table->date('data');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uwagi');
    }
};
