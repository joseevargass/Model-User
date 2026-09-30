<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'José Velázquez',
            'username' => 'josev',
            'email'    => 'jose@example.com',
            'password' => 'password123',
        ]);

        User::create([
            'name'     => 'María García',
            'username' => 'mariag',
            'email'    => 'maria@example.com',
            'password' => 'password456',
        ]);
    }
}
