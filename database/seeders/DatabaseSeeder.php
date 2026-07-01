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
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \App\Models\CafeTable::create([
            'name' => 'Meja 1',
            'code' => 'meja-1',
        ]);

        \App\Models\CafeTable::create([
            'name' => 'Meja 2',
            'code' => 'meja-2',
        ]);

        \App\Models\MenuItem::create([
            'name' => 'Espresso',
            'description' => 'Kopi hitam kuat dan aromatik.',
            'price' => 22000,
            'category' => 'drink',
            'active' => true,
        ]);

        \App\Models\MenuItem::create([
            'name' => 'Latte',
            'description' => 'Kopi susu lembut dengan busa tipis.',
            'price' => 32000,
            'category' => 'drink',
            'active' => true,
        ]);

        \App\Models\MenuItem::create([
            'name' => 'Croissant',
            'description' => 'Roti mentega renyah.',
            'price' => 19000,
            'category' => 'food',
            'active' => true,
        ]);

        \App\Models\MenuItem::create([
            'name' => 'Sandwich Ayam',
            'description' => 'Sandwich hangat dengan ayam dan sayuran.',
            'price' => 28000,
            'category' => 'food',
            'active' => true,
        ]);
    }
}
