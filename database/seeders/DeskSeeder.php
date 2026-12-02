<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ChevrutaPair::query()->updateOrCreate(
            ['pair_name' => 'Pair 1'],
            [
                'pair_name' => 'Pair 1',
                'text_name' => 'Text 1',
                'next_on' => '2026-12-02',
                'place_name' => 'Place 1',
                'daf_or_parasha' => 'Daf or parasha 1',
                'weekly' => true,
                'question' => 'Notes for question you left open on record 1.'
            ]
        );
        \App\Models\ChevrutaPair::query()->updateOrCreate(
            ['pair_name' => 'Pair 2'],
            [
                'pair_name' => 'Pair 2',
                'text_name' => 'Text 2',
                'next_on' => '2026-12-03',
                'place_name' => 'Place 2',
                'daf_or_parasha' => 'Daf or parasha 2',
                'weekly' => false,
                'question' => 'Notes for question you left open on record 2.'
            ]
        );
        \App\Models\ChevrutaPair::query()->updateOrCreate(
            ['pair_name' => 'Pair 3'],
            [
                'pair_name' => 'Pair 3',
                'text_name' => 'Text 3',
                'next_on' => '2026-12-04',
                'place_name' => 'Place 3',
                'daf_or_parasha' => 'Daf or parasha 3',
                'weekly' => true,
                'question' => 'Notes for question you left open on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Chevrutahall Shul',
                'reach' => 'desk1@torah-study-group.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Chevrutahall Shul',
                'reach' => 'desk2@torah-study-group.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Chevrutahall Shul',
                'reach' => 'desk3@torah-study-group.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
