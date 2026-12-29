<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'School',
                'type' => 'education',
                'icon' => 'school',
                'cost' => 50000,
                'duration_months' => 6,
                'capacity' => 300,
            ],
            [
                'name' => 'Hospital',
                'type' => 'health',
                'icon' => 'hospital',
                'cost' => 150000,
                'duration_months' => 12,
                'capacity' => 500,
            ],
            [
                'name' => 'Park',
                'type' => 'green',
                'icon' => 'tree',
                'cost' => 10000,
                'duration_months' => 2,
                'capacity' => 200,
            ],
            [
                'name' => 'Residential Building',
                'type' => 'housing',
                'icon' => 'home',
                'cost' => 80000,
                'duration_months' => 8,
                'capacity' => 100,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name']],
                $facility
            );
        }
    }
}