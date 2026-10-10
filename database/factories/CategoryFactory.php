<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Category::class; // возвращает полное имя класса(строку), т.е.laravel узнает для какой модели эта фабрика работает

    public function definition(): array
    {
        $name = ucfirst($this->faker->unique()->words(2, true));  // ucfirst() - берет эту строку и делает первую букву заглавной
        // words(2, true) - генерирует 2 случайных слова, true - означает, что слова вернутся одной строкой, а не массивом, получится что-то вроде "blue sky"

        // это возвращаемый массив, данными которого при создании заполнит модель
        return [
            'name' => $name,
            'slug' => Str::slug($name), // из названия делают "slug", превращает пробелы в дефисы, приводит все к нижнему регистру и убирает лишние символы
            'sort_order' => 0,  // поле для сортировки. Значение 0 означает, что по умолчанию эта запись не имеет приоритета в порядке вывода. Позже можно
            // менять значения (1, 2, 20, 100) чтобы вручную управлять порядком в списке.
            //
        ];
    }
}
