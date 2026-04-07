<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Instrument;

class InstrumentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Instrument::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stock = $this->faker->randomElement(['Microsoft', 'Apple', 'Alphabet', 'Amazon']);
        return [
            'type' => $this->faker->word,
            'symbol' => Str::random(5),
            'company_name' => $stock,
            'icon' => '/icons/'.$stock.'.png',
            'price' => $this->faker->randomFloat(2, 50, 200),
            'volume' => $this->faker->randomNumber(4),
            'market_cap' => $this->faker->randomFloat(2, 1000000, 5000000),
            '52_week_high' => $this->faker->randomFloat(2, 100, 300),
            '52_week_low' => $this->faker->randomFloat(2, 50, 150),
            'earnings_per_share_eps' => $this->faker->randomFloat(2, 1, 5),
            'sector' => $this->faker->word,
            'date_updated' => $this->faker->date,
            'exchange' => $this->faker->word,
            'description' => $this->faker->paragraph,
        ];
    }
}
