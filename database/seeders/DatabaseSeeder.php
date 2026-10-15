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
        // 1. Сначала создаем небольшой пул "реальных" пользователей и категорий
        $users = User::factory(5)->create();            // Всего 5 пользователей
        $categories = Category::factory(10)->create();  // Всего 10 категорий

        // 2. Создаем 50 объявлений, но "перерабатываем" (recycle) созданных выше юзеров и категории
        Listing::factory(30)
            ->recycle([$users, $categories])  // <-- МАГИЯ ЗДЕСЬ
            ->create();
    }
}
