<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Demo accounts, password for both: password
    public function run(): void
    {
        User::create(['name' => 'Aram', 'email' => 'aram@foodtrack.test', 'password' => 'password']);
        User::create(['name' => 'Sara', 'email' => 'sara@foodtrack.test', 'password' => 'password']);

        foreach (['Kebab' => 8000, 'Dolma' => 7000, 'Shawarma' => 4000, 'Pizza' => 10000, 'Biryani' => 9000] as $name => $price) {
            MenuItem::create(['name' => $name, 'price' => $price]);
        }
    }
}
