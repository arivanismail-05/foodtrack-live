<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data. Every account uses the password: password
     */
    public function run(): void
    {
        // Who uses the system
        User::create(['name' => 'Erbil Kitchen', 'email' => 'kitchen@foodtrack.test', 'role' => 'restaurant', 'password' => 'password']);

        $aram = User::create(['name' => 'Aram', 'email' => 'aram@foodtrack.test', 'role' => 'customer', 'password' => 'password']);
        $sara = User::create(['name' => 'Sara', 'email' => 'sara@foodtrack.test', 'role' => 'customer', 'password' => 'password']);

        User::create(['name' => 'Karwan', 'email' => 'karwan@foodtrack.test', 'role' => 'driver', 'password' => 'password']);
        User::create(['name' => 'Dilan', 'email' => 'dilan@foodtrack.test', 'role' => 'driver', 'password' => 'password']);

        // The menu
        $kebab = MenuItem::create(['name' => 'Kebab', 'price' => 8000]);
        $dolma = MenuItem::create(['name' => 'Dolma', 'price' => 7000]);
        MenuItem::create(['name' => 'Shawarma', 'price' => 4000]);
        MenuItem::create(['name' => 'Pizza', 'price' => 10000]);

        // One order for each customer
        Order::create(['user_id' => $aram->id, 'menu_item_id' => $kebab->id]);
        Order::create(['user_id' => $sara->id, 'menu_item_id' => $dolma->id]);
    }
}
