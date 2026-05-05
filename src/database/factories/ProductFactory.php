<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
        'product_number' => strtoupper($this->faker->bothify('kau#####')), // 例: AB-12345
        'product_name' => mb_substr($this->faker->realText(25),0,25) , // 25文字以内
        ];
    }
}
