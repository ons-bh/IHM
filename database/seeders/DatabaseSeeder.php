<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name'      => 'Admin ',
            'email'     => 'admin@gmail.tn',
            'password'  => bcrypt('admin123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // 2. Categories & Specialites
        $this->call(CategoriesSeeder::class);

        // 3. Quelques recruteurs
        $recruteurUser = User::create([
            'name'      => 'HR Manager',
            'email'     => 'hr@company.com',
            'password'  => bcrypt('password'),
            'role'      => 'recruteur',
            'is_active' => true,
        ]);

        \App\Models\Recruteur::create([
            'user_id'           => $recruteurUser->id,
            'raison_sociale'    => 'Innovate Tech',
            'matricule_fiscal'  => '1234567/A/M/000',
            'statut_validation' => 'valide',
            'ville'             => 'Tunis',
        ]);

        // 4. Create some job offers
        $categories = \App\Models\Categorie::with('specialites')->get();
        
        foreach ($categories as $cat) {
            foreach ($cat->specialites->take(2) as $spec) {
                \App\Models\Offre::create([
                    'user_id' => $recruteurUser->id,
                    'categorie_id' => $cat->id,
                    'specialite_id' => $spec->id,
                    'titre' => 'Développeur ' . $spec->nom,
                    'description' => "Nous recherchons un talent en " . $spec->nom . " pour rejoindre notre équipe dynamique.",
                    'exigences' => "Expérience avec " . $spec->nom . "\nEsprit d'équipe\nCapacité d'adaptation",
                    'type_contrat' => 'CDI',
                    'localisation' => 'Tunis',
                    'salaire_min' => 1500,
                    'salaire_max' => 2500,
                    'statut' => 'active',
                    'date_expiration' => now()->addMonths(2),
                ]);
            }
        }
    }
}
