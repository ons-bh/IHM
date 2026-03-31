<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Categorie;
use App\Models\Specialite;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
    [
        'nom'   => 'Informatique',
        'slug'  => 'informatique',
        'icone' => 'fas fa-laptop-code',
        'ordre' => 1,
        'specialites' => [
            'Développement Web',
            'Développement Mobile',
            'Intelligence Artificielle',
            'Cybersécurité',
            'Base de données',
            'DevOps & Cloud',
            'Réseaux & Systèmes',
        ],
    ],
    [
        'nom'   => 'Électrique',
        'slug'  => 'electrique',
        'icone' => 'fas fa-bolt',
        'ordre' => 2,
        'specialites' => [
            'Électronique',
            'Génie électrique',
            'Automatisation',
            'Énergies renouvelables',
            'Électrotechnique',
        ],
    ],
    [
        'nom'   => 'Mécatronique',
        'slug'  => 'mecatronique',
        'icone' => 'fas fa-cogs',
        'ordre' => 3,
        'specialites' => [
            'Robotique',
            'Systèmes embarqués',
            'Mécanique industrielle',
            'Instrumentation',
            'Maintenance industrielle',
        ],
    ],
];

        foreach ($data as $item) {
            // Crée ou retrouve la catégorie par son slug
            $categorie = Categorie::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'nom'   => $item['nom'],
                    'icone' => $item['icone'],
                    'ordre' => $item['ordre'],
                ]
            );

            // Crée chaque spécialité liée à cette catégorie
            foreach ($item['specialites'] as $nomSpecialite) {
                Specialite::firstOrCreate(
                    [
                        'categorie_id' => $categorie->id,
                        'nom'          => $nomSpecialite,
                    ],
                    [
                        'slug' => Str::slug($nomSpecialite),
                    ]
                );
            }
        }

        $this->command->info('✅ ' . Categorie::count() . ' catégories et ' . Specialite::count() . ' spécialités créées.');
    }
}