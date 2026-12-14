<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donneur_id')->constrained('donneurs')->cascadeOnDelete();
            $table->foreignId('demande_id')->nullable()->constrained('demandes')->nullOnDelete();
            $table->string('canal', 20)->default('whatsapp');      // whatsapp, sms
            $table->string('statut', 20)->default('en_attente');   // en_attente, envoye, echec
            $table->dateTime('envoye_le')->nullable();
            $table->timestamps();

            $table->index(['donneur_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
