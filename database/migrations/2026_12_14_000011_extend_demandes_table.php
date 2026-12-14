<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // On retire les cles etrangeres avant de modifier les colonnes.
        Schema::table('demandes', function (Blueprint $table) {
            $table->dropForeign(['structure_id']);
            $table->dropForeign(['groupe_id']);
        });

        Schema::table('demandes', function (Blueprint $table) {
            // Une demande peut exister sans structure (saisie par un operateur),
            // et sans groupe sanguin (journee de collecte, information).
            $table->unsignedBigInteger('structure_id')->nullable()->change();
            $table->unsignedBigInteger('groupe_id')->nullable()->change();
            $table->dateTime('delai')->nullable()->change();

            $table->string('type', 20)->default('demande')->after('id');   // demande | collecte | info
            $table->string('lieu', 150)->nullable()->after('ville_id');
            $table->dateTime('date_collecte')->nullable()->after('lieu');
            $table->string('source', 20)->default('structure')->after('statut'); // structure | operateur | admin
            $table->foreignId('saisie_par')->nullable()->after('source')->constrained('users')->nullOnDelete();

            $table->foreign('structure_id')->references('id')->on('structures')->nullOnDelete();
            $table->foreign('groupe_id')->references('id')->on('groupes_sanguins')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->dropForeign(['saisie_par']);
            $table->dropForeign(['structure_id']);
            $table->dropForeign(['groupe_id']);
            $table->dropColumn(['type', 'lieu', 'date_collecte', 'source', 'saisie_par']);
        });
    }
};
