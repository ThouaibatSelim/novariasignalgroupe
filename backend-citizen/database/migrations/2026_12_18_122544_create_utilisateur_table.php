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
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 190)->unique();
            $table->string('mot_de_passe_hash', 255);
            $table->foreignId('role_id')->constrained('role')->restrictOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('service')->restrictOnDelete();
            $table->unsignedSmallInteger('nb_echecs_connexion')->default(0);
            $table->dateTime('bloque_jusqu_a')->nullable();
            $table->dateTime('notifications_lues_jusqu_a')->nullable();
            $table->dateTime('cree_le')->useCurrent();
            $table->dateTime('anonymise_le')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateur');
    }
};
