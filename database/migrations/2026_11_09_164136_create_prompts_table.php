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
        Schema::create('prompts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type');
            $table->string('categorie')->index();
            $table->string('partie')->nullable();
            $table->string('chapitre')->nullable();
            $table->string('section')->nullable();
            $table->string('renvoi_chapitre')->nullable();
            $table->string('titre');
            $table->string('outils')->nullable();
            $table->text('texte');
            $table->json('crochets');
            $table->json('a_joindre');
            $table->json('a_joindre_conseille');
            $table->text('conseils')->nullable();
            $table->text('search_text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompts');
    }
};
