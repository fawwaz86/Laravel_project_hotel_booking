<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'admin',
            'phone' => '0123456789',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345'), 
            'role' => 'admin',
        ]);

        // Customer user
        User::create([
            'name' => 'customer',
            'phone' => '0987654321',
            'email' => 'user@gmail.com',
            'password' => Hash::make('12345'), 
            'role' => 'customer',
        ]);

        //Create faker customer users
        $faker = Faker::create();

        for ($i = 0; $i < 3; $i++) {
            User::create([
                'name' => $faker->name,
                'phone' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password'), 
                'role' => 'customer', 
            ]);
        }
    }
}
