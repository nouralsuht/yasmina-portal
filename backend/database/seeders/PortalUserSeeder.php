<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PortalUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $users = [
    ['name' => 'Nour', 'email' => 'agent1@example.com', 'role' => 'agent'],
    ['name' => 'Rawan', 'email' => 'agent2@example.com', 'role' => 'agent'],
    ['name' => 'Tala', 'email' => 'manager@example.com', 'role' => 'manager'],
];

    foreach ($users as $user) {
        User::updateOrCreate(
            ['email' => $user['email']],
            [
                'name' => $user['name'],
                'role' => $user['role'],
                'password' => Hash::make('YasminaDemo123!'),
            ]
        );
    }
}
}
