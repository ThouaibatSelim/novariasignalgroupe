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

            Schema::create('signalement', function (Blueprint $table) use ($statuts) {
                $table->id();
                $table->string('reference', 20)->unique();
                $table->string('titre', 100);
                $table->text('description');
                $table->foreignId('categorie_id')->constrained('categorie')->restrictOnDelete();
                $table->foreignId('quartier_id')->constrained('quartier')->restrictOnDelete();
                $table->string('adresse', 200)->nullable();
                $table->decimal('latitude', 9, 6)->nullable();
                $table->decimal('longitude', 9, 6)->nullable();
                $table->enum('statut', $statuts)->default('NOUVEAU');
                $table->foreignId('auteur_id')->constrained('utilisateur')->restrictOnDelete();
                $table->foreignId('agent_id')->nullable()->constrained('utilisateur')->nullOnDelete();
                $table->unsignedInteger('version')->default(1);
                $table->dateTime('cree_le')->useCurrent();
                $table->dateTime('resolu_le')->nullable();

                $table->index(['statut', 'categorie_id'], 'idx_statut_categorie');
                $table->index(['quartier_id', 'cree_le'], 'idx_quartier_date');
            });

            DB::statement('ALTER TABLE signalement ADD CONSTRAINT chk_localisation
                        CHECK (adresse IS NOT NULL OR latitude IS NOT NULL)');
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signalement');
    }
};
