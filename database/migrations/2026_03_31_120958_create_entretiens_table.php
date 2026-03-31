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
       Schema::create('entretiens', function (Blueprint $table) {
    $table->id();
    $table->foreignId('candidature_id')->constrained()->onDelete('cascade');
    $table->enum('type', ['presentiel', 'visioconference', 'telephonique']);
    $table->dateTime('date_heure');
    $table->string('lieu')->nullable();          // pour présentiel
    $table->string('lien_meet')->nullable();      // pour visio
    $table->integer('duree_minutes')->default(60);
    $table->text('notes')->nullable();
    $table->enum('statut', ['planifie', 'confirme', 'annule', 'termine'])->default('planifie');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entretiens');
    }
};
