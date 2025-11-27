<?php
// database/seeders/StudentSeeder.php
namespace Database\Seeders;

use App\Models\Student;
use App\Models\Enrollment;
use App\Models\SchoolLevel;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Exécuter les seeds de la base de données.
     */
    public function run(): void
    {
        // Récupérer les parents
        $parents = \App\Models\ParentModel::with('user')->get();
        $schoolLevels = SchoolLevel::all();
        $currentYear = now()->year;
        $academicYear = "{$currentYear}-" . ($currentYear + 1);

        $students = [
            [
                'first_name' => 'Akofa',
                'last_name' => 'Mensah',
                'birth_date' => '2018-05-15',
                'birth_place' => 'Lomé',
                'gender' => 'female',
                'nationality' => 'Togolaise',
                'previous_school' => 'Jardin d\'Enfants Les Poussins'
            ],
            [
                'first_name' => 'Kodjo',
                'last_name' => 'Mensah',
                'birth_date' => '2016-08-22',
                'birth_place' => 'Lomé',
                'gender' => 'male',
                'nationality' => 'Togolaise',
                'previous_school' => 'École Primaire Tokoin'
            ],
            [
                'first_name' => 'Amina',
                'last_name' => 'Johnson',
                'birth_date' => '2019-02-10',
                'birth_place' => 'Lomé',
                'gender' => 'female',
                'nationality' => 'Togolaise',
                'previous_school' => 'Crèche Les Anges'
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Johnson',
                'birth_date' => '2015-11-30',
                'birth_place' => 'Lomé',
                'gender' => 'male',
                'nationality' => 'Togolaise',
                'previous_school' => 'École Primaire Bè'
            ],
            [
                'first_name' => 'Séna',
                'last_name' => 'Agbeto',
                'birth_date' => '2017-07-18',
                'birth_place' => 'Lomé',
                'gender' => 'female',
                'nationality' => 'Togolaise',
                'previous_school' => 'Jardin d\'Enfants Nyékonakpoè'
            ],
            [
                'first_name' => 'Komivi',
                'last_name' => 'Agbeto',
                'birth_date' => '2014-04-25',
                'birth_place' => 'Lomé',
                'gender' => 'male',
                'nationality' => 'Togolaise',
                'previous_school' => 'École Primaire Nyékonakpoè'
            ],
            [
                'first_name' => 'Fatou',
                'last_name' => 'Diallo',
                'birth_date' => '2018-12-05',
                'birth_place' => 'Lomé',
                'gender' => 'female',
                'nationality' => 'Togolaise',
                'previous_school' => 'Garderie Agoè'
            ],
            [
                'first_name' => 'Mohamed',
                'last_name' => 'Diallo',
                'birth_date' => '2013-09-14',
                'birth_place' => 'Lomé',
                'gender' => 'male',
                'nationality' => 'Togolaise',
                'previous_school' => 'École Primaire Agoè'
            ],
            [
                'first_name' => 'Grace',
                'last_name' => 'Adjo',
                'birth_date' => '2016-03-08',
                'birth_place' => 'Lomé',
                'gender' => 'female',
                'nationality' => 'Togolaise',
                'previous_school' => 'École Maternelle Adidogomé'
            ],
            [
                'first_name' => 'Marc',
                'last_name' => 'Adjo',
                'birth_date' => '2012-06-20',
                'birth_place' => 'Lomé',
                'gender' => 'male',
                'nationality' => 'Togolaise',
                'previous_school' => 'Collège Adidogomé'
            ]
        ];

        $studentIndex = 0;
        foreach ($parents as $parent) {
            // Créer 2 élèves par parent
            for ($i = 0; $i < 2; $i++) {
                if (isset($students[$studentIndex])) {
                    $studentData = $students[$studentIndex];

                    $student = Student::create([
                        'parent_id' => $parent->id,
                        'first_name' => $studentData['first_name'],
                        'last_name' => $studentData['last_name'],
                        'birth_date' => $studentData['birth_date'],
                        'birth_place' => $studentData['birth_place'],
                        'gender' => $studentData['gender'],
                        'nationality' => $studentData['nationality'],
                        'previous_school' => $studentData['previous_school']
                    ]);

                    // Créer une inscription pour chaque élève
                    $schoolLevel = $schoolLevels->random();
                    $status = ['pending', 'approved', 'rejected'][rand(0, 2)];

                    Enrollment::create([
                        'student_id' => $student->id,
                        'school_level_id' => $schoolLevel->id,
                        'academic_year' => $academicYear,
                        'status' => $status,
                        'notes' => $status == 'rejected' ? 'Documents incomplets. Veuillez fournir le certificat de vaccination.' : null
                    ]);

                    $studentIndex++;
                }
            }
        }

        $this->command->info('Élèves de test créés avec succès!');
    }
}
