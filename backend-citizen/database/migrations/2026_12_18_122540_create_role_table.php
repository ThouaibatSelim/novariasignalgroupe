<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('role', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
        });

        DB::table('role')->insert([
            ['code' => 'VISITEUR'],
            ['code' => 'CITOYEN'],
            ['code' => 'AGENT'],
            ['code' => 'RESPONSABLE'],
            ['code' => 'EXPLOITANT'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('role');
    }
};
