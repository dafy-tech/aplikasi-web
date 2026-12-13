<?php

declare(strict_types=1);

namespace App\Enums;

enum CourseCategory: string
{
    case Multimedia = 'multimedia';
    case SoftwareEngineering = 'software_engineering';
    case GameDev = 'game_dev';
    case DataScience = 'data_science';
    case Network = 'network';

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
