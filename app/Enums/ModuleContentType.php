<?php

declare(strict_types=1);

namespace App\Enums;

enum ModuleContentType: string
{
    case Article = 'article';
    case Video = 'video';
    case Interactive = 'interactive';
    case Quiz = 'quiz';

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
