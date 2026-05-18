<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            [
                'name' => 'Dark Souls III',
                'description' => 'Game action RPG yang menantang dengan grafis memukau',
                'price' => 299000,
                'stock' => 50,
                'category_id' => 1,
            ],
            [
                'name' => 'Elden Ring',
                'description' => 'RPG dengan dunia terbuka yang luas',
                'price' => 599000,
                'stock' => 75,
                'category_id' => 2,
            ],
            [
                'name' => 'Starcraft II',
                'description' => 'Real-time strategy game yang kompetitif',
                'price' => 199000,
                'stock' => 100,
                'category_id' => 3,
            ],
            [
                'name' => 'The Legend of Zelda: Breath of the Wild',
                'description' => 'Game adventure dengan puzzle menakjubkan',
                'price' => 399000,
                'stock' => 60,
                'category_id' => 4,
            ],
            [
                'name' => 'Portal 2',
                'description' => 'Game puzzle dengan mekanika unik',
                'price' => 149000,
                'stock' => 80,
                'category_id' => 5,
            ],
            [
                'name' => 'FIFA 24',
                'description' => 'Game sepak bola dengan lisensi resmi',
                'price' => 449000,
                'stock' => 120,
                'category_id' => 6,
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}
