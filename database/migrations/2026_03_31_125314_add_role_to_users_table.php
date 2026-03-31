<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajout après 'password' pour la lisibilité
            $table->enum('role', ['candidat', 'recruteur', 'admin'])
                  ->default('candidat')
                  ->after('password');

            // Contrôle de blocage par l'admin
            $table->boolean('is_active')
                  ->default(true)
                  ->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};