<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Replace these sample areas with your real areas.
        $areas = [
            ['name' => 'Central', 'district' => 'Sample District', 'division' => 'Sample Division'],
            ['name' => 'North',   'district' => 'Sample District', 'division' => 'Sample Division'],
            ['name' => 'South',   'district' => 'Sample District', 'division' => 'Sample Division'],
            ['name' => 'East',    'district' => 'Sample District', 'division' => 'Sample Division'],
            ['name' => 'West',    'district' => 'Sample District', 'division' => 'Sample Division'],
        ];

        foreach ($areas as $area) {
            Area::firstOrCreate(['name' => $area['name'], 'district' => $area['district']], $area);
        }
    }
}
