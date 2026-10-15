<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Listing::class;

    public function definition(): array
    {
        $faker = \Faker\Factory::create('ru_RU');
        $title = ucfirst($faker->unique()->words(4, true));

        return [
            'user_id' => User::factory(), // автор создается сам, если не передали
            'category_id' => Category::factory(),
            'title' => $title,
            // число-суффикс гарантирует уникальность slug при одинаковых названиях.
            'slug' => Str::slug($title) . '-' . $faker->unique()->numberBetween(1000, 9999),
            'price' => $faker->randomFloat(2, 300, 150000),
            'description' => $faker->paragraph(5),
            'status' => ListingStatus::Active,
            'published_at' => $faker->dateTimeBetween('-30 days'),
        ];
    }
}

// 2.3.5
