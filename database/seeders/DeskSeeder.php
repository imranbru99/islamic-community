<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HalaqaNight::query()->updateOrCreate(
            ['circle_name' => 'Circle 1'],
            [
                'circle_name' => 'Circle 1',
                'book_name' => 'Book 1',
                'host_name' => 'Host 1',
                'next_on' => '2026-12-02',
                'after_isha' => true,
                'seats' => 3,
                'topic' => 'Notes for topic on record 1.'
            ]
        );
        \App\Models\HalaqaNight::query()->updateOrCreate(
            ['circle_name' => 'Circle 2'],
            [
                'circle_name' => 'Circle 2',
                'book_name' => 'Book 2',
                'host_name' => 'Host 2',
                'next_on' => '2026-12-03',
                'after_isha' => false,
                'seats' => 7,
                'topic' => 'Notes for topic on record 2.'
            ]
        );
        \App\Models\HalaqaNight::query()->updateOrCreate(
            ['circle_name' => 'Circle 3'],
            [
                'circle_name' => 'Circle 3',
                'book_name' => 'Book 3',
                'host_name' => 'Host 3',
                'next_on' => '2026-12-04',
                'after_isha' => true,
                'seats' => 11,
                'topic' => 'Notes for topic on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Nightcircle Masjid',
                'reach' => 'desk1@islamic-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Nightcircle Masjid',
                'reach' => 'desk2@islamic-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Nightcircle Masjid',
                'reach' => 'desk3@islamic-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
