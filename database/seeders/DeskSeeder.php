<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TimelineEvent::query()->updateOrCreate(
            ['event_name' => 'Event 1'],
            [
                'event_name' => 'Event 1',
                'era_name' => 'Era 1',
                'book_name' => 'Book 1',
                'teach_order' => 3,
                'canon_note' => 'Canon note 1',
                'core' => true,
                'summary' => 'Notes for summary on record 1.'
            ]
        );
        \App\Models\TimelineEvent::query()->updateOrCreate(
            ['event_name' => 'Event 2'],
            [
                'event_name' => 'Event 2',
                'era_name' => 'Era 2',
                'book_name' => 'Book 2',
                'teach_order' => 7,
                'canon_note' => 'Canon note 2',
                'core' => false,
                'summary' => 'Notes for summary on record 2.'
            ]
        );
        \App\Models\TimelineEvent::query()->updateOrCreate(
            ['event_name' => 'Event 3'],
            [
                'event_name' => 'Event 3',
                'era_name' => 'Era 3',
                'book_name' => 'Book 3',
                'teach_order' => 11,
                'canon_note' => 'Canon note 3',
                'core' => true,
                'summary' => 'Notes for summary on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Salvationline Ministry',
                'reach' => 'desk1@bible-timeline.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Salvationline Ministry',
                'reach' => 'desk2@bible-timeline.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Salvationline Ministry',
                'reach' => 'desk3@bible-timeline.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
