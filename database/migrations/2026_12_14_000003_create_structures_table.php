<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('structures', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->string('type', 50);                    // clinique, hopital, maternite, association
            $table->foreignId('ville_id')->constrained('villes')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('contact', 30)->nullable();
            $table->string('statut', 20)->default('en_attente'); // en_attente, valide, suspendu
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['ville_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('structures');
    }
};
