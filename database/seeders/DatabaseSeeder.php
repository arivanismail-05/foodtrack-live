<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Kebab' => 8000, 'Dolma' => 7000, 'Shawarma' => 4000, 'Pizza' => 10000, 'Biryani' => 9000] as $name => $price) {
            MenuItem::create(['name' => $name, 'price' => $price]);
        }
    }
}
