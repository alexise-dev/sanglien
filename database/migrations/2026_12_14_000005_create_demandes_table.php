<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('structure_id')->constrained('structures')->cascadeOnDelete();
            $table->foreignId('groupe_id')->constrained('groupes_sanguins')->restrictOnDelete();
            $table->foreignId('ville_id')->constrained('villes')->restrictOnDelete();
            $table->unsignedSmallInteger('nombre')->default(1);      // donneurs recherchés
            $table->dateTime('delai');                               // fin de validité
            $table->text('message')->nullable();
            $table->string('statut', 20)->default('ouverte');        // ouverte, close, expiree
            $table->timestamps();

            $table->index(['ville_id', 'groupe_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
