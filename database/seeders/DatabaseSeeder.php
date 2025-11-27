<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SchoolLevelSeeder::class,
            UserSeeder::class,
            StudentSeeder::class, // Optionnel - décommentez si vous voulez des élèves de test
        ]);
    }
}
