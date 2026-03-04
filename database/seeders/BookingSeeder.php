<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use Faker\Factory as Faker;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Get faker customer users
        $customers = User::where('role', 'customer')
                         ->take(3)
                         ->get();

        foreach ($customers as $customer) {
            for ($i = 0; $i < rand(3, 5); $i++) {

                $checkIn  = $faker->dateTimeBetween('+1 days', '+1 month');
                $checkOut = (clone $checkIn)->modify('+' . rand(1, 5) . ' days');

                Booking::create([
                    'user_id'         => $customer->id,
                    'guest_name'      => $faker->name,
                    'guest_email'     => $faker->safeEmail,
                    'guest_phone'     => $faker->phoneNumber,
                    'room_type'       => $faker->randomElement(['Single', 'Double', 'Suite']),
                    'check_in_date'   => $checkIn->format('Y-m-d'),
                    'check_out_date'  => $checkOut->format('Y-m-d'),
                    'guests_count'    => $faker->numberBetween(1, 4),
                    'booking_status'  => $faker->randomElement(['pending', 'confirmed', 'cancelled']),
                    'special_request' => $faker->optional()->sentence,
                ]);
            }
        }
    }
}
