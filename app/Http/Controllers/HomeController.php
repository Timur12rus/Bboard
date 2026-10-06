<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Временные данные для витрины
        // В Главе 2 заменим из настоящими данными из базы
        $featuredListings = [
            ['title' => 'iPhone 15 Pro, 256 ГБ', 'price' => 74990, 'city' => 'Москва'],
            ['title' => 'Велосипед горный, 27,5"', 'price' => 18500, 'city' => 'Казань'],
            ['title' => 'Диван-книжка, состояние отличное', 'price' => 9200, 'city' => 'Санкт-Петербург'],
            ['title' => 'Гитара Yamaha F310', 'price' => 12400, 'city' => 'Новосибирск'],
        ];

        return view('home', [
            'featuredListings' => $featuredListings,
        ]);
    }
}
