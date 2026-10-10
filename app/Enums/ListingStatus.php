<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Draft = 'draft';            // черновик - виден только автору
    case Moderation = 'moderation';  // ждет проверки модератора
    case Active = 'active';         // опубликовано, видно всем
    case Archived = 'archived';     // снято с публикации

    // Человекочитаемое название - для показа на странице.
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Черновик',
            self::Moderation => 'На модерации',
            self::Active => 'Активно',
            self::Archived => 'В архиве',
        };
    }
}
