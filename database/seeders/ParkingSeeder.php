<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Parking;

class ParkingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'ticket_id' => 'PKR-44695',
                'vehicle_number' => 'KT 1234 AB',
                'zone' => 'Zone A1',
                'location' => 'Parkir Mall E-Walk, Balikpapan',
                'check_in' => '2025-05-06 08:15:00',
                'check_out' => '2025-05-06 09:45:00',
                'total_payment' => 8000,
                'status' => 'out'
            ],
            [
                'ticket_id' => 'PKR-44700',
                'vehicle_number' => 'DA 5678 CD',
                'zone' => 'Zone B2',
                'location' => 'Parkir Bandara Sepinggan',
                'check_in' => '2025-05-06 09:00:00',
                'check_out' => null,
                'total_payment' => null,
                'status' => 'in'
            ],
            [
                'ticket_id' => 'PKR-44710',
                'vehicle_number' => 'KT 9012 EF',
                'zone' => 'Zone C3',
                'location' => 'Parkir Rumah Sakit Pertamina',
                'check_in' => '2025-05-06 07:30:00',
                'check_out' => '2025-05-06 08:30:00',
                'total_payment' => 6000,
                'status' => 'out'
            ],
        ];

        foreach ($data as $item) {
            Parking::create($item);
        }
    }
}
