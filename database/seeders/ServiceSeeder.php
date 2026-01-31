<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::truncate();

        Service::create([
            'name' => 'Consultation',
            'type' => 'consult',
            'price' => 15,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'CBC Test',
            'type' => 'lab',
            'price' => 5,
            'is_active' => true,
        ]);

        Service::create([
            'name' => 'X-Ray',
            'type' => 'lab',
            'price' => 12,
            'is_active' => true,
        ]);
    }
}
