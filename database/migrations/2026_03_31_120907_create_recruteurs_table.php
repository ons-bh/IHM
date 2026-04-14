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
        Schema::create('recruteurs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('raison_sociale');
    $table->string('poste')->nullable(); // poste de la personne qui gère le compte
    $table->string('specialite')->nullable(); // domaine d'activité
    $table->string('matricule_fiscal')->unique();
    $table->string('secteur_activite')->nullable();
    $table->text('description_entreprise')->nullable();
    $table->string('logo_path')->nullable();
    $table->string('site_web')->nullable();
    $table->string('adresse')->nullable();
    $table->string('ville')->nullable();
    $table->integer('taille_entreprise')->nullable(); // nb employés
    $table->enum('statut_validation', ['en_attente', 'valide', 'rejete'])->default('en_attente');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruteurs');
    }
};
