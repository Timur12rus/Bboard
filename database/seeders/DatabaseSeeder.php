<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // -------Дерево категорий -------------------------------
        $electronics = Category::create([
            'name' => 'Электроника', 'slug' => 'elektronika', 'sort_order' => 1,
        ]);

        $transport = Category::create([
            'name' => 'Транспорт', 'slug' => 'transport', 'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Для дома и дачи', 'slug' => 'dom-i-dacha', 'sort_order' => 3,
        ]);

        // Подкатегории: parent_id указывает на родителя.
        Category::create([
            'name' => 'Телефоны', 'slug' => 'telefony', 'sort_order' => 1,
            'parent_id' => $electronics->id,
        ]);

        Category::create([
            'name' => 'Автомобили', 'slug' => 'avtomobili', 'sort_order' => 1,
            'parent_id' => $transport->id,
        ]);

        // ----Пользователи и объявления--------------------
        $users = User::factory()->count(5)->create();
        $categories = Category::all();

        // recycle(): фабрика не будет плодить новых пользователей
        // и категории, а возьмет их уже из созданных.
        Listing::factory()
            ->count(40)
            ->recycle([$users, $categories])
            ->create();
    }
}
