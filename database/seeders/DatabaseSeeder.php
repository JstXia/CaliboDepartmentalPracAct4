<?php

namespace Database\Seeders;

use App\Models\MuralInspection;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(['email' => env('ADMIN_EMAIL', 'admin@example.test')], [
            'name' => env('ADMIN_NAME', 'Mural Administrator'),
            'username' => env('ADMIN_USERNAME', 'admin'),
            'password' => env('ADMIN_PASSWORD', 'ChangeMe-2026!'),
        ]);
        if (! $admin->username) {
            $admin->username = env('ADMIN_USERNAME', 'admin');
            $admin->save();
        }
        $rows = [
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-02', 'Good', 0, 'Colors and surface are in good condition.'],
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-16', 'Peeling', 55, 'Large area of paint is lifting; schedule restoration.'],
            ['MUR-002', 'The Reading Tree', 'School', '2026-11-03', 'Faded', 19, 'Some fading is visible on the sun-exposed wall.'],
            ['MUR-003', 'Market Morning', 'Public Market', '2026-11-04', 'Faded', 20, 'Fading covers about one fifth of the mural.'],
            ['MUR-004', 'Hands of the Community', 'Community Center', '2026-11-05', 'Damaged', 8, 'Localized impact damage requires attention.'],
            ['MUR-005', 'Birds Over Davao', 'Park', '2026-11-06', 'Faded', 50, 'Half of the artwork is faded.'],
            ['MUR-006', 'Our Shared Garden', 'School', '2026-11-09', 'Peeling', 12, 'Paint peeling along lower edge.'],
            ['MUR-007', 'Colors of the Coast', 'Public Market', '2026-11-10', 'Good', 0, 'No visible surface deterioration.'],
        ];
        foreach ($rows as [$code, $name, $site, $date, $condition, $percent, $notes]) {
            MuralInspection::updateOrCreate(['mural_code' => $code, 'inspection_date' => $date.' 00:00:00'], [
                'user_id' => $admin->id, 'mural_name' => $name, 'site_type' => $site,
                'condition' => $condition, 'affected_area_percent' => $percent,
                'inspection_notes' => $notes, 'follow_up_priority' => MuralInspection::calculatePriority($condition, $percent),
            ]);
        }
    }
}
