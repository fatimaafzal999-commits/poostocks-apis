<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Instrument;
use Database\Factories\InstrumentFactory;

class InstrumentSeeder extends Seeder
{
    public function run()
    {
        Instrument::factory()->count(5)->create();
    }
}
