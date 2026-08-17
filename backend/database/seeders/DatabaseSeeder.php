<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Automatically create passport keys and personal client if they don't exist
        if (!\Laravel\Passport\Client::where('personal_access_client', true)->exists()) {
            Artisan::call('passport:client', [
                '--personal' => true,
                '--name' => config('app.name') . ' Personal Access Client',
                '--no-interaction' => true,
            ]);
        }

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password123'),
            ]
        );

        $this->call([
            ProjectSeeder::class,
        ]);
    }
}
