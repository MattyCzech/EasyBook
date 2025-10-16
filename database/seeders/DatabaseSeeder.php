<?php

namespace Database\Seeders;

use App\Models\Service;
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

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Service::factory()->create([
            'name' => 'Konzultace',
            'description' => 'Pojďme si popovídat o vašich potřebách a navrhnout řešení.',
            'price' => 500.00,
        ]);

        Service::factory()->create([
            'name' => 'Analýza webu',
            'description' => 'Zhodnotíme váš web po technické i obsahové stránce a doporučíme zlepšení.',
            'price' => 500.00,
        ]);
    }
}
