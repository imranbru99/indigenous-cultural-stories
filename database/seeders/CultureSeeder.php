<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A story that was offered'],
            [
                'title' => 'A story that was offered',
                'happened_on' => 'Children\'s shelf',
                'place' => 'Only public tellings',
                'summary' => 'Some stories are for children and some are kept. This desk only holds tales already published for a general reader.',
                'practice' => 'If you cannot name the teller and the people, leave the card blank.',
                'source' => 'Story ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Watch the front row'],
            [
                'title' => 'Watch the front row',
                'happened_on' => 'Kapa haka',
                'place' => 'Aotearoa',
                'summary' => 'A group performance with its own tutors. The actions have meanings.',
                'practice' => 'Learn from the rōpū. Do not teach it from a clip.',
                'source' => 'Performance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Rongoā is a practice'],
            [
                'title' => 'Rongoā is a practice',
                'happened_on' => 'Not a product list',
                'place' => 'Māori healing',
                'summary' => 'Healing knowledge sits with practitioners.',
                'practice' => 'No plant and no method on this desk.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A marae'],
            [
                'title' => 'A marae',
                'happened_on' => 'You were invited',
                'place' => 'Aotearoa',
                'summary' => 'The meeting house has rules: shoes, photographs, and where to sit.',
                'practice' => 'The kaumātua sets them, not this app.',
                'source' => 'Marae custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Matariki'],
            [
                'title' => 'Matariki',
                'happened_on' => '10 July 2026',
                'place' => 'Aotearoa New Zealand',
                'summary' => 'The Māori new year, a Friday public holiday in 2026. The cluster rises. Communities remember the dead and plan the year.',
                'practice' => 'Use the reo the iwi uses. This card is not a karakia.',
                'source' => 'New Zealand public holiday calendar and Ethnic Communities date list, 2026',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Waitangi Day'],
            [
                'title' => 'Waitangi Day',
                'happened_on' => '6 February',
                'place' => 'Aotearoa New Zealand',
                'summary' => 'The day of the 1840 treaty. It is a public holiday and a political day, not a costume event.',
                'practice' => 'Read a short history from a Māori and a Crown source before you write a caption.',
                'source' => 'New Zealand public holiday',
            ]
        );
    }
}
