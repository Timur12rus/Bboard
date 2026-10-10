<?php

namespace App\Models;

use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Listing extends Model
{
    use HasFactory;

    // подключает фабрики - о них в следующем шаге

    // белый списко колонок, без него оптовое заполнение запрещено, с ним разрешено только по списку
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'price',
        'description',
        'status',
        'published_at',
    ];

    // Касты: во что превращать значения колонок, когда достаем их из базы.
    // "переводчик" типов. Благодаря ему $listing->status - это объект enum
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'status' => ListingStatus::class,   // строка из базы -> объект enum
            'published_at' => 'datetime',       // строка -> объект-дата
        ];
    }

    // Автор объявления.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Категория объявления.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* Скоупы - переиспользуемые куски запросов.
    Вызов: Listing::query()->published  */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ListingStatus::Active)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    // пункт 2.3.4. стр. 36/158

}
