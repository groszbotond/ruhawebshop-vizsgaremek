<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ruhashop.hu'],
            [
                'name' => 'Admin Felhasználó',
                'password' => bcrypt('Admin1234!'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'vasarlo@ruhashop.hu'],
            [
                'name' => 'Teszt Vásárló',
                'password' => bcrypt('User1234!'),
                'is_admin' => false,
            ]
        );
    }
}