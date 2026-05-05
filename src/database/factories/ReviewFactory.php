<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(), // 新しくユーザーを作って紐付ける
            'product_id' => \App\Models\Product::factory(), // 新しく商品を作って紐付ける
            'title' => $this->faker->realText(15),
            'content' => $this->faker->realText(100),
        ];
    }
}
