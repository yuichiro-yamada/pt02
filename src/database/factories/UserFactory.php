<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => mb_substr($this->faker->name(),0,20),
            'email' => mb_substr($this->faker->unique()->safeEmail(),0,50),
            'email_verified_at' => now(),
            'department' => $this->faker->randomElement(['情報システム部', '営業部', '開発部', '人事部', '総務部']),
            'password' => bcrypt('password'), // password
            'remember_token' => Str::random(10),
            'is_admin' => false, // デフォルトは一般ユーザー
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
