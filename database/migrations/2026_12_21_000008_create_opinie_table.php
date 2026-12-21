<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opinie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_ucznia')->constrained('uczniowie')->cascadeOnDelete();
            $table->string('numer_opinii')->unique(); // tekstowy numer opinii/orzeczenia, to nie jest id
            $table->text('opinia_w_sprawie');
            $table->date('data_wydania');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opinie');
    }
};
