<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DeenEpisode::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 1'],
            [
                'lesson_title' => 'Lesson 1',
                'speaker_name' => 'Speaker 1',
                'topic_name' => 'fiqh',
                'heard_on' => '2026-12-02',
                'paused_minute' => 3,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 1.'
            ]
        );
        \App\Models\DeenEpisode::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 2'],
            [
                'lesson_title' => 'Lesson 2',
                'speaker_name' => 'Speaker 2',
                'topic_name' => 'seerah',
                'heard_on' => '2026-12-03',
                'paused_minute' => 7,
                'finished' => false,
                'takeaway' => 'Notes for takeaway on record 2.'
            ]
        );
        \App\Models\DeenEpisode::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 3'],
            [
                'lesson_title' => 'Lesson 3',
                'speaker_name' => 'Speaker 3',
                'topic_name' => 'tafsir',
                'heard_on' => '2026-12-04',
                'paused_minute' => 11,
                'finished' => true,
                'takeaway' => 'Notes for takeaway on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Deencast Masjid',
                'reach' => 'desk1@islamic-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Deencast Masjid',
                'reach' => 'desk2@islamic-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Deencast Masjid',
                'reach' => 'desk3@islamic-podcast.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
