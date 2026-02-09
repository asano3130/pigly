<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\WeightLog;

class WeightLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'date' => $this->faker->date(),
            'weight' => $this->faker->randomFloat(1, 40, 90),
            'calories' => $this->faker->numberBetween(1200, 3000),
            'exercise_time' => $this->faker->time('H:i'),
            'exercise_content' => $this->faker->realText(30),
        ];
    }
}
