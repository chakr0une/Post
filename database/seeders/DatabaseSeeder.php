<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Delete all users (cascade will clean posts)
        User::query()->delete();

        // Call dedicated seeders
        $this->call([
            TestUserSeeder::class,
            PostSeeder::class,
        ]);
    }
}
