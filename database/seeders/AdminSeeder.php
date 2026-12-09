<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
{
    \App\Models\User::create([
        'name' => 'Admin Vibe Crew',
        'email' => 'admin@vibecrew.id',
        'password' => bcrypt('password123'),
        'role' => 'admin',
    ]);
}
}
