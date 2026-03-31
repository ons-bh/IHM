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
       Schema::create('offres', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // recruteur
    $table->foreignId('categorie_id')->constrained();
    $table->foreignId('specialite_id')->nullable()->constrained();
    $table->string('titre');
    $table->text('description');
    $table->text('exigences')->nullable();
    $table->enum('type_contrat', ['CDI', 'CDD', 'Stage', 'Freelance', 'Alternance']);
    $table->string('niveau_etude')->nullable();
    $table->string('experience_requise')->nullable();
    $table->string('localisation');
    $table->decimal('salaire_min', 10, 2)->nullable();
    $table->decimal('salaire_max', 10, 2)->nullable();
    $table->json('tags')->nullable(); // ["laravel","php","mysql"]
    $table->enum('statut', ['active', 'archivee', 'expiree', 'en_attente_approbation'])->default('active');
    $table->date('date_expiration');
    $table->integer('vues')->default(0);
    $table->timestamps();
 
    $table->index(['statut', 'date_expiration']);
    $table->index('categorie_id');
    $table->fullText(['titre', 'description']); // recherche full-text
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};
