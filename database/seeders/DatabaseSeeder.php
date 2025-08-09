<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Parking;
use Database\Seeders\ParkingSeeder;
use Database\Seeders\ParkingSpotSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            ParkingSeeder::class,
            ParkingSpotSeeder::class,
        ]);

        // \App\Models\User::factory(10)->create();
    }
}
