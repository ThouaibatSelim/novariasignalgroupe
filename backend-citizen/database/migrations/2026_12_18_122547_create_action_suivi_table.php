<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $statuts = ['NOUVEAU', 'PRIS_EN_CHARGE', 'EN_COURS', 'RESOLU', 'REJETE'];

        Schema::create('action_suivi', function (Blueprint $table) use ($statuts) {
            $table->id();
            $table->foreignId('signalement_id')->constrained('signalement')->restrictOnDelete();
            $table->foreignId('utilisateur_id')->constrained('utilisateur')->restrictOnDelete();
            $table->enum('type_action', ['CREATION', 'CHANGEMENT_STATUT', 'AFFECTATION',
                                        'REOUVERTURE', 'COMMENTAIRE_SUPPRIME']);
            $table->enum('ancien_statut', $statuts)->nullable();
            $table->enum('nouveau_statut', $statuts)->nullable();
            $table->string('motif', 500)->nullable();
            $table->dateTime('cree_le')->useCurrent();

            $table->index(['signalement_id', 'cree_le']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action_suivi');
    }
};
