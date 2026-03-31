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
        Schema::create('profiles_candidat', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('specialite')->nullable();
    $table->string('diplome')->nullable();
    $table->string('niveau_etude')->nullable();
    $table->text('experience')->nullable();
    $table->json('competences')->nullable(); // ["PHP", "Laravel", ...]
    $table->string('cv_path')->nullable();
    $table->string('photo_path')->nullable();
    $table->string('adresse')->nullable();
    $table->string('ville')->nullable();
    $table->string('linkedin')->nullable();
    $table->text('bio')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles_candidat');
    }
};
