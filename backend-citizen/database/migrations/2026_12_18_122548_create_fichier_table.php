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
        Schema::create('fichier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('signalement_id')->unique()->constrained('signalement')->restrictOnDelete();
            $table->string('nom_stockage', 100)->unique();
            $table->string('type_mime', 50);
            $table->unsignedInteger('taille');
            $table->char('empreinte_sha256', 64);
            $table->dateTime('cree_le')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fichier');
    }
};
