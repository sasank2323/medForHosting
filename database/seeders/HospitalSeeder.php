<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hospitals = [
            [
                'name' => 'Apollo Hospital',
                'state' => 'Delhi',
                'district' => 'New Delhi',
                'area' => 'Sarita Vihar',
                'address' => 'Sarita Vihar, Delhi-Mathura Road, New Delhi',
                'pincode' => '110076',
                'latitude' => 28.5273,
                'longitude' => 77.2888,
                'is_verified' => true,
            ],
            [
                'name' => 'Fortis Hospital',
                'state' => 'Karnataka',
                'district' => 'Bangalore',
                'area' => 'Bannerghatta Road',
                'address' => '154/9, Bannerghatta Road, Opposite IIM-B, Bangalore',
                'pincode' => '560076',
                'latitude' => 12.8914,
                'longitude' => 77.5960,
                'is_verified' => true,
            ],
            [
                'name' => 'Max Super Speciality Hospital',
                'state' => 'Delhi',
                'district' => 'New Delhi',
                'area' => 'Saket',
                'address' => '1, Press Enclave Road, Saket, New Delhi',
                'pincode' => '110017',
                'latitude' => 28.5275,
                'longitude' => 77.2132,
                'is_verified' => true,
            ],
            [
                'name' => 'Manipal Hospital',
                'state' => 'Karnataka',
                'district' => 'Bangalore',
                'area' => 'Old Airport Road',
                'address' => '98, Old Airport Road, Bangalore',
                'pincode' => '560017',
                'latitude' => 12.9591,
                'longitude' => 77.6482,
                'is_verified' => true,
            ],
            [
                'name' => 'AIIMS',
                'state' => 'Delhi',
                'district' => 'New Delhi',
                'area' => 'Ansari Nagar',
                'address' => 'Sri Aurobindo Marg, Ansari Nagar, New Delhi',
                'pincode' => '110029',
                'latitude' => 28.5672,
                'longitude' => 77.2100,
                'is_verified' => true,
            ],
            [
                'name' => 'Lilavati Hospital',
                'state' => 'Maharashtra',
                'district' => 'Mumbai',
                'area' => 'Bandra West',
                'address' => 'A-791, Bandra Reclamation, Bandra West, Mumbai',
                'pincode' => '400050',
                'latitude' => 19.0505,
                'longitude' => 72.8286,
                'is_verified' => true,
            ],
        ];

        foreach ($hospitals as $hospital) {
            Hospital::create($hospital);
        }
    }
}
