<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donneur_id')->constrained('donneurs')->cascadeOnDelete();
            $table->foreignId('structure_id')->nullable()->constrained('structures')->nullOnDelete();
            $table->date('date_don');
            $table->timestamps();

            $table->index(['donneur_id', 'date_don']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dons');
    }
};
