<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donneurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('nom', 120);
            $table->string('telephone', 20)->unique();
            $table->foreignId('ville_id')->constrained('villes')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('quartier', 120)->nullable();
            $table->foreignId('groupe_id')->constrained('groupes_sanguins')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('dernier_don')->nullable();
            $table->boolean('consentement')->default(false);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->index(['groupe_id', 'ville_id', 'actif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donneurs');
    }
};
