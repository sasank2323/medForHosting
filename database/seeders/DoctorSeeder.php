<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Hospital;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            // Apollo Hospital Doctors
            [
                'hospital_name' => 'Apollo Hospital',
                'name' => 'Dr. Rajesh Sharma',
                'specialization' => 'Cardiologist',
                'experience' => 15,
            ],
            [
                'hospital_name' => 'Apollo Hospital',
                'name' => 'Dr. Priya Patel',
                'specialization' => 'Neurologist',
                'experience' => 12,
            ],
            [
                'hospital_name' => 'Apollo Hospital',
                'name' => 'Dr. Amit Kumar',
                'specialization' => 'Orthopedic Surgeon',
                'experience' => 10,
            ],
            // Fortis Hospital Doctors
            [
                'hospital_name' => 'Fortis Hospital',
                'name' => 'Dr. Suresh Reddy',
                'specialization' => 'Oncologist',
                'experience' => 18,
            ],
            [
                'hospital_name' => 'Fortis Hospital',
                'name' => 'Dr. Meera Gupta',
                'specialization' => 'Gynecologist',
                'experience' => 14,
            ],
            // Max Hospital Doctors
            [
                'hospital_name' => 'Max Super Speciality Hospital',
                'name' => 'Dr. Vikram Singh',
                'specialization' => 'Urologist',
                'experience' => 16,
            ],
            [
                'hospital_name' => 'Max Super Speciality Hospital',
                'name' => 'Dr. Anjali Desai',
                'specialization' => 'Pediatrician',
                'experience' => 11,
            ],
            // Manipal Hospital Doctors
            [
                'hospital_name' => 'Manipal Hospital',
                'name' => 'Dr. Ravi Kumar',
                'specialization' => 'Gastroenterologist',
                'experience' => 13,
            ],
            [
                'hospital_name' => 'Manipal Hospital',
                'name' => 'Dr. Sunita Rao',
                'specialization' => 'Dermatologist',
                'experience' => 9,
            ],
            // AIIMS Doctors
            [
                'hospital_name' => 'AIIMS',
                'name' => 'Dr. Arun Verma',
                'specialization' => 'General Physician',
                'experience' => 20,
            ],
            [
                'hospital_name' => 'AIIMS',
                'name' => 'Dr. Kavita Sharma',
                'specialization' => 'Endocrinologist',
                'experience' => 17,
            ],
            // Lilavati Hospital Doctors
            [
                'hospital_name' => 'Lilavati Hospital',
                'name' => 'Dr. Sanjay Mehta',
                'specialization' => 'Nephrologist',
                'experience' => 19,
            ],
            [
                'hospital_name' => 'Lilavati Hospital',
                'name' => 'Dr. Pooja Shah',
                'specialization' => 'Ophthalmologist',
                'experience' => 12,
            ],
        ];

        foreach ($doctors as $doctorData) {
            $hospital = Hospital::where('name', $doctorData['hospital_name'])->first();
            
            if ($hospital) {
                Doctor::create([
                    'hospital_id' => $hospital->id,
                    'name' => $doctorData['name'],
                    'specialization' => $doctorData['specialization'],
                    'experience' => $doctorData['experience'],
                ]);
            }
        }
    }
}
