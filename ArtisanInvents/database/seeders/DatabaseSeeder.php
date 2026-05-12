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

        $demo = [
            'username' => 'artisanuser',
            'full_name' => 'ArtisanUser',
            'email' => 'artisan@example.com',
            'password' => Hash::make('password'),
        ];

        $legacy = User::where('email', 'test@example.com')->first();
        if ($legacy) {
            $legacy->update($demo);
        } else {
            User::updateOrCreate(
                ['email' => 'artisan@example.com'],
                $demo
            );
        }
    }
}
