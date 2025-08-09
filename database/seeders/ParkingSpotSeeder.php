<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParkingSpot;

class ParkingSpotSeeder extends Seeder
{
    public function run()
    {
        $spots = [
            ['Parkir Mall Ewalk', 'Jl. Jendral Sudirman No.1', -1.2375, 116.8523, 3000],
            ['Parkir Bandara Sepinggan', 'Jl. Marsma Iswahyudi', -1.2401, 116.8545, 4000],
            ['Parkir Plaza Balikpapan', 'Jl. Jend. Sudirman No.2', -1.2385, 116.8510, 3500],
            ['Parkir Pasar Klandasan', 'Jl. Ahmad Yani', -1.2360, 116.8538, 2000],
            ['Parkir RSUD Kanujoso', 'Jl. MT Haryono', -1.2393, 116.8502, 5000],
            ['Parkir Terminal Batu Ampar', 'Jl. Letjen Suprapto', -1.2350, 116.8550, 2500],
            ['Parkir Taman Bekapai', 'Jl. Jendral Sudirman No.50', -1.2379, 116.8560, 3000],
            ['Parkir Hotel Grand Tjokro', 'Jl. ARS Muhammad', -1.2400, 116.8520, 6000],
            ['Parkir Masjid Agung At-Taqwa', 'Jl. Jend. Sudirman No.3', -1.2368, 116.8500, 1000],
            ['Parkir Kantor Pos Pusat', 'Jl. Mayor Jenderal Sutoyo', -1.2387, 116.8537, 3000],
        ];

        foreach ($spots as $s) {
            ParkingSpot::create([
                'name'          => $s[0],
                'address'       => $s[1],
                'latitude'      => $s[2],
                'longitude'     => $s[3],
                'rate_per_hour' => $s[4],
            ]);
        }
    }
}
