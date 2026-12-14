<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reponses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes')->cascadeOnDelete();
            $table->foreignId('donneur_id')->constrained('donneurs')->cascadeOnDelete();
            $table->string('reponse', 20);        // disponible, indisponible
            $table->dateTime('repondu_le');
            $table->timestamps();

            $table->unique(['demande_id', 'donneur_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponses');
    }
};
