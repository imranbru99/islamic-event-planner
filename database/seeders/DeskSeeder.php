<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\UmmahEvent::query()->updateOrCreate(
            ['event_name' => 'Event 1'],
            [
                'event_name' => 'Event 1',
                'kind' => 'halaqa',
                'meets_on' => '2026-12-02 07:30',
                'masjid_name' => 'Masjid 1',
                'expected' => 3,
                'confirmed' => true,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\UmmahEvent::query()->updateOrCreate(
            ['event_name' => 'Event 2'],
            [
                'event_name' => 'Event 2',
                'kind' => 'janazah',
                'meets_on' => '2026-12-03 08:30',
                'masjid_name' => 'Masjid 2',
                'expected' => 7,
                'confirmed' => false,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\UmmahEvent::query()->updateOrCreate(
            ['event_name' => 'Event 3'],
            [
                'event_name' => 'Event 3',
                'kind' => 'iftar',
                'meets_on' => '2026-12-04 09:30',
                'masjid_name' => 'Masjid 3',
                'expected' => 11,
                'confirmed' => true,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Ummahevent Masjid',
                'reach' => 'desk1@islamic-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Ummahevent Masjid',
                'reach' => 'desk2@islamic-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Ummahevent Masjid',
                'reach' => 'desk3@islamic-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
