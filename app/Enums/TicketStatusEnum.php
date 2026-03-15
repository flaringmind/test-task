<?php

namespace App\Enums;

enum TicketStatusEnum: string
{
    case NEW = 'new';
    case IN_PROGRESS = 'in_progress';
    case PROCESSED = 'processed';

    public function label(): string
    {
        return match($this) {
            self::NEW => 'Новая',
            self::IN_PROGRESS => 'В работе',
            self::PROCESSED => 'Обработана'
        };
    }

    public function color(): string
    {
        return match($this) {
            self::NEW => 'bg-green-100 text-green-700',
            self::IN_PROGRESS => 'bg-yellow-100 text-yellow-700',
            self::PROCESSED => 'bg-gray-100 text-gray-700'
        };
    }
}
