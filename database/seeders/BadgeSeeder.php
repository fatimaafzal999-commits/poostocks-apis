<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use URL;
use App\Models\Badge;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $badges = [
            [
                'name' => 'Carefree',
                'icon' => '/static/badges/carefree.svg'
            ],
            [
                'name' => 'Disappointing',
                'icon' => '/static/badges/disappointing.svg'
            ],
            [
                'name' => 'Disguised',
                'icon' => '/static/badges/disguised.svg'
            ],
            [
                'name' => 'Evil',
                'icon' => '/static/badges/evil.svg'
            ],
            [
                'name' => 'Distraught',
                'icon' => '/static/badges/distraught.svg'
            ],
            [
                'name' => 'Exasperating',
                'icon' => '/static/badges/Exasperating.svg'
            ],
            [
                'name' => 'Proud',
                'icon' => '/static/badges/proud.svg'
            ],
            [
                'name' => 'Sarcastic',
                'icon' => '/static/badges/sarcastic.svg'
            ],
            [
                'name' => 'Stinking',
                'icon' => '/static/badges/stinking.svg'
            ],
        ];

        foreach ($badges as $badge) {
            $badgeEx = Badge::where('name', $badge['name'])->first();
            if (!$badgeEx) {
                Badge::create($badge);
            }
        }
    }
}
