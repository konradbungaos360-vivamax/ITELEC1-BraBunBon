<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Accommodation;

class AccommodationSeeder extends Seeder
{
    public function run(): void
    {
        $private = Category::where(
            'name', 'Private Room'
        )->firstOrFail();

        $shared = Category::where(
            'name', 'Shared Bed Space'
        )->firstOrFail();

        $accommodations = [
            ['Room 101', $private->id, 3500, 1],
            ['Room 102', $private->id, 3800, 1],
            ['Room 103', $private->id, 4000, 1],
            ['Room 104', $private->id, 4200, 1],
            ['Room 105', $private->id, 4500, 1],

            ['Shared Room 201', $shared->id, 1500, 4],
            ['Shared Room 202', $shared->id, 1800, 4],
            ['Shared Room 203', $shared->id, 2000, 3],
            ['Shared Room 204', $shared->id, 2200, 3],
            ['Shared Room 205', $shared->id, 2500, 2],
        ];

        foreach ($accommodations as $room) {
            Accommodation::firstOrCreate(
                ['name' => $room[0]],
                [
                    'category_id' => $room[1],
                    'description' => 'Student accommodation in Mandaue City.',
                    'rental_rate' => $room[2],
                    'capacity' => $room[3],
                    'vacancies' => $room[3],
                ]
            );
        }
    }
}
