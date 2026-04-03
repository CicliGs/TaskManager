<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Available task statuses.
 */
enum TaskStatus: string
{
    case NEW = 'new';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';

    /** @return array<string, string> */
    public static function labels(): array
    {
        return [
            self::NEW->value => 'Новая',
            self::IN_PROGRESS->value => 'В работе',
            self::DONE->value => 'Выполнена',
        ];
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::cases()
        );
    }
}
