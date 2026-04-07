<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sewer;
use Faker\Factory as FakerFactory;

class SewerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = FakerFactory::create();

        // Define the number of Sewers (hashtags) to create
        $numberOfSewers = rand(10, 20);

        for ($i = 0; $i < $numberOfSewers; $i++) {
            $sewer = new Sewer([
                'name' => strtoupper($faker->unique()->word), // Prefix with "#" to represent a hashtag
            ]);
            $sewer->save();
        }
    }
}
