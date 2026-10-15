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

        // realText(60) генерирует русский текст длиной 60 символов
        // rtrim убирает возможную точку в конце, ucfirst делает превую букву заглавной
        $title = ucfirst(rtrim($this->faker->realText(60), '.'));

        return [
            // Автоматически создает пользователя, если не передан явно
            'user_id' => User::factory(), // автор создается сам, если не передали
            'category_id' => Category::factory(),
            'title' => $title,
            // Транслитерируем заголовок и добавляем случайное число для 100% уникальности
            'slug' => Str::slug(Str::transliterate($title) . '-' . $this->faker->unique()->numberBetween(1000, 9999)),
            // Цена от 500 до 150 000 с 2 знаками после запятой
            'price' => $this->faker->randomFloat(2, 300, 150000),

            // realText(400) генерирует красивый русский абзац описания (400 символов)
            'description' => $this->faker->realText(400),
            // Статус из нашего Enum
            'status' => ListingStatus::Active,
            'published_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    // Состояние неопубликованное объявление (черновик), чтобы создавать неопубликованные объявления
    /* Используется definition() + draft()
    $draft = Listing::factory()->draft()->create();
    Результат: status = Draft, published_at = null
    */
    public function draft(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => ListingStatus::Draft,
                'published_at' => null,
            ];
        });
    }
}


