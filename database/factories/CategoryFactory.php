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

    // заранее подготавленный список реалистичных категорий на русском языке
    private const CATEGORY_NAMES = [
        'Электроника',
        'Недвижимость',
        'Транспорт',
        'Одежда и обувь',
        'Мебель и интерьер',
        'Спорт и отдых',
        'Детский мир',
        'Бытовая техника',
        'Работа',
        'Услуги',
        'Животные',
        'Хобби и творчество',
        'Стройматериалы',
        'Красота и здоровье',
        'Продукты питания',
    ];

    public function definition(): array
    {
        // берем случайное уникальное название из нашего массива
        $name = $this->faker->unique()->randomElement(self::CATEGORY_NAMES);
        // words(2, true) - генерирует 2 случайных слова, true - означает, что слова вернутся одной строкой, а не массивом, получится что-то вроде "blue sky"

        // это возвращаемый массив, данными которого при создании заполнит модель
        return [
            'name' => ucfirst($name),
            // Str::transliterate превратит "Электроника" в "Elektronika" для безопасного URL
            'slug' => Str::slug($name), // из названия делают "slug", превращает пробелы в дефисы, приводит все к нижнему регистру и убирает лишние символы
            'sort_order' => 0,  // поле для сортировки. Значение 0 означает, что по умолчанию эта запись не имеет приоритета в порядке вывода. Позже можно
            // менять значения (1, 2, 20, 100) чтобы вручную управлять порядком в списке.
            //
        ];
    }

    // 2.3.6
}
