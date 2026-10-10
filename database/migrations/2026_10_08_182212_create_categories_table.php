<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();   // колонка id, номер строки
            $table->string('name', 100);        // название: "Электроника", до 100 символов
            $table->string('slug', 120)->unique();      // для адреса страницы, уникальный
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('categories')  // колонка-ссылка на эту же таблицу: база проверит, что родитель существует
                ->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();       // created_at и updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
