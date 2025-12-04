<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Vérifier si l'utilisateur existe déjà avant de le créer
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'), // Assurez-vous d'avoir un mot de passe
                'email_verified_at' => now(),
            ]
        );
        
        $this->call(ArticleSeeder::class);
    }


}
