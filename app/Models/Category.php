<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    // Какие колонки можно заполнять "оптом" (массовое заполнение).
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'sort_order',
    ];

    // Родительская категория (у корневых - пусто).
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    // Все объявления категории.
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }
}
