<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groupes_sanguins', function (Blueprint $table) {
            $table->id();
            $table->string('libelle', 5)->unique();   // A+, O-, AB+ ...
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groupes_sanguins');
    }
};
