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
        User::factory()->admin()->create([
            'name' => 'Admin Perpustakaan',
            'username' => 'admin',
            'email' => 'admin@pustaku.test',
            'password' => Hash::make('password'),
        ]);

        User::factory()->count(15)->create();

        $this->call([
            BookSeeder::class,
            BorrowingSeeder::class,
        ]);
    }
}
