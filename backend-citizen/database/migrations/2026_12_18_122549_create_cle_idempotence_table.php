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

        Schema::create('cle_idempotence', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 100);
            $table->foreignId('utilisateur_id')->constrained('utilisateur')->restrictOnDelete();
            $table->unsignedSmallInteger('code_http');
            $table->json('reponse');
            $table->dateTime('cree_le')->useCurrent();

            $table->unique(['utilisateur_id', 'cle']);
            $table->index('cree_le');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cle_idempotence');
    }
};
