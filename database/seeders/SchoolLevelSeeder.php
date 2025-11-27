<?php
// database/seeders/SchoolLevelSeeder.php
namespace Database\Seeders;

use App\Models\SchoolLevel;
use Illuminate\Database\Seeder;

class SchoolLevelSeeder extends Seeder
{
    /**
     * Exécuter les seeds de la base de données.
     */
    public function run(): void
    {
        $levels = [
            [
                'name' => 'Maternelle',
                'slug' => 'maternelle',
                'description' => 'Cycle d\'enseignement pré-élémentaire pour les enfants de 3 à 5 ans',
                'is_active' => true
            ],
            [
                'name' => 'Cours Préparatoire (CP)',
                'slug' => 'cours-preparatoire',
                'description' => 'Première année de l\'enseignement primaire',
                'is_active' => true
            ],
            [
                'name' => 'Cours Élémentaire 1 (CE1)',
                'slug' => 'cours-elementaire-1',
                'description' => 'Deuxième année de l\'enseignement primaire',
                'is_active' => true
            ],
            [
                'name' => 'Cours Élémentaire 2 (CE2)',
                'slug' => 'cours-elementaire-2',
                'description' => 'Troisième année de l\'enseignement primaire',
                'is_active' => true
            ],
            [
                'name' => 'Cours Moyen 1 (CM1)',
                'slug' => 'cours-moyen-1',
                'description' => 'Quatrième année de l\'enseignement primaire',
                'is_active' => true
            ],
            [
                'name' => 'Cours Moyen 2 (CM2)',
                'slug' => 'cours-moyen-2',
                'description' => 'Cinquième année de l\'enseignement primaire',
                'is_active' => true
            ],
            [
                'name' => 'Sixième',
                'slug' => 'sixieme',
                'description' => 'Première année du collège',
                'is_active' => true
            ],
            [
                'name' => 'Cinquième',
                'slug' => 'cinquieme',
                'description' => 'Deuxième année du collège',
                'is_active' => true
            ],
            [
                'name' => 'Quatrième',
                'slug' => 'quatrieme',
                'description' => 'Troisième année du collège',
                'is_active' => true
            ],
            [
                'name' => 'Troisième',
                'slug' => 'troisieme',
                'description' => 'Quatrième année du collège',
                'is_active' => true
            ],
            [
                'name' => 'Seconde',
                'slug' => 'seconde',
                'description' => 'Première année du lycée',
                'is_active' => true
            ],
            [
                'name' => 'Première',
                'slug' => 'premiere',
                'description' => 'Deuxième année du lycée',
                'is_active' => true
            ],
            [
                'name' => 'Terminale',
                'slug' => 'terminale',
                'description' => 'Troisième année du lycée',
                'is_active' => true
            ]
        ];

        foreach ($levels as $level) {
            SchoolLevel::create($level);
        }
    }
}
