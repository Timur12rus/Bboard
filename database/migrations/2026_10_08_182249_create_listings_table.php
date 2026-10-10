<?php

use App\Enums\ListingStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            // Автор. Объявление не бывает без владельца:
            // удален пользователь - удалены и его объявления.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Категория.удалять категории, в которых есть объявления, нельзя!
            $table->string('title', 120);
            $table->string('slug', 160)->unique();
            $table->decimal('price', 12, 2)->nullable();
            $table->text('description');
            $table->string('status', 20)
                ->default(ListingStatus::Draft->value)  // новое объявление-черновик
                ->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            // Индекс под главный запрос сайта:
            // "активные объявления, свежие сверху".
            $table->index(['status', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
