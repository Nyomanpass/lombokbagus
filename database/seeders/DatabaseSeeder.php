<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(TourSeeder::class);

        User::updateOrCreate(
            ['email' => 'admin@lombokbagus.test'],
            ['name' => 'Admin Lombok Bagus', 'phone' => '081234567890', 'password' => 'password', 'is_admin' => true],
        );
    }
}
