<?php
// database/seeders/UserSeeder.php
namespace Database\Seeders;

use App\Models\User;
use App\Models\ParentModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Exécuter les seeds de la base de données.
     */
    public function run(): void
    {
        // Créer un administrateur
        $admin = User::create([
            'name' => 'Admin ÉduConnect',
            'email' => 'admin@educonnect.tg',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Créer des parents de test
        $parents = [
            [
                'name' => 'Koffi Mensah',
                'email' => 'koffi.mensah@example.tg',
                'password' => Hash::make('password123'),
                'phone' => '+228 90 12 34 56',
                'address' => 'Rue du Commerce, Tokoin',
                'relationship' => 'Père',
                'city' => 'Lomé'
            ],
            [
                'name' => 'Afi Johnson',
                'email' => 'afi.johnson@example.tg',
                'password' => Hash::make('password123'),
                'phone' => '+228 91 23 45 67',
                'address' => 'Avenue de la Paix, Bè',
                'relationship' => 'Mère',
                'city' => 'Lomé'
            ],
            [
                'name' => 'Komlan Agbeto',
                'email' => 'komlan.agbeto@example.tg',
                'password' => Hash::make('password123'),
                'phone' => '+228 92 34 56 78',
                'address' => 'Boulevard du 13 Janvier, Nyékonakpoè',
                'relationship' => 'Père',
                'city' => 'Lomé'
            ],
            [
                'name' => 'Mariam Diallo',
                'email' => 'mariam.diallo@example.tg',
                'password' => Hash::make('password123'),
                'phone' => '+228 93 45 67 89',
                'address' => 'Rue des Écoles, Agoè',
                'relationship' => 'Mère',
                'city' => 'Lomé'
            ],
            [
                'name' => 'Yao Adjo',
                'email' => 'yao.adjo@example.tg',
                'password' => Hash::make('password123'),
                'phone' => '+228 94 56 78 90',
                'address' => 'Avenue de la Libération, Adidogomé',
                'relationship' => 'Tuteur',
                'city' => 'Lomé'
            ]
        ];

        foreach ($parents as $parentData) {
            $user = User::create([
                'name' => $parentData['name'],
                'email' => $parentData['email'],
                'password' => $parentData['password'],
                'email_verified_at' => now(),
            ]);

            ParentModel::create([
                'user_id' => $user->id,
                'phone' => $parentData['phone'],
                'address' => $parentData['address'],
                'relationship' => $parentData['relationship'],
                'city' => $parentData['city']
            ]);
        }

        $this->command->info('Utilisateurs de test créés avec succès!');
        $this->command->info('Admin: admin@educonnect.tg / password123');
        $this->command->info('Parents: email@example.tg / password123');
    }
}
