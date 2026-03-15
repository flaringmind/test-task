<?php

declare(strict_types=1);

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class TicketFilter extends AbstractFilter
{
    const PHONE_NUMBER = 'phone_number';
    const EMAIL = 'email';
    const STATUS = 'status';
    const DATE_FROM = 'date_from';
    const DATE_TO = 'date_to';

    public function getCallbacks(): array
    {
        return [
                self::PHONE_NUMBER => 'phoneNumber',
                self::EMAIL => 'email',
                self::STATUS => 'status',
                self::DATE_FROM =>'dateFrom',
                self::DATE_TO => 'dateTo',
        ];
    }

    public function phoneNumber(Builder $query, $value): void
    {
        $query->whereHas('customer', function ($q) use ($value) {
            $q->where('phone_number', 'like', "%{$value}%");
        });
    }

    public function email(Builder $query, $value): void
    {
        $query->whereHas('customer', function ($q) use ($value) {
            $q->where('email', 'like', "%{$value}%");
        });
    }

    public function status(Builder $query, $value): void
    {
        $query->where('status', $value);
    }

    public function dateFrom(Builder $query, $value): void
    {
        $query->where('created_at', '>=', $value);
    }

    public function dateTo(Builder $query, $value): void
    {
        $query->where('created_at', '<=', $value);
    }
}
