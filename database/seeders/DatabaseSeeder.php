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
      \App\Models\User::updateOrCreate(
    ['email' => 'admin@lppm.test'],
    ['name' => 'Admin LPPM', 'password' => env('ADMIN_PASSWORD')]
);
    }
}
