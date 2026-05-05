<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::factory()->create([
            'name' => '管理者ユーザー',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'department' => '情報システム部',
        ]);

        // 1. 一般ユーザーと商品を作成
        $users = \App\Models\User::factory(10)->create();
        $products = \App\Models\Product::factory(20)->create();

        // 2. レビューを作成（recycleを使わない古いバージョン向けの書き方）
        \App\Models\Review::factory(70)->make()->each(function ($review) use ($users, $products) {
            $review->user_id = $users->random()->id;
            $review->product_id = $products->random()->id;
            $review->save();
        });
    }
}
