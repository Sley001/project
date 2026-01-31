<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        Patient::truncate();

        Patient::create([
            'code' => 'PT-001',
            'full_name' => 'Test Patient 1',
            'gender' => 'male',
            'phone' => '012345678',
            'address' => 'Phnom Penh',
        ]);

        Patient::create([
            'code' => 'PT-002',
            'full_name' => 'Test Patient 2',
            'gender' => 'female',
            'phone' => '098765432',
            'address' => 'Siem Reap',
        ]);
    }
}
