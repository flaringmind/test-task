<?php

namespace App\Repositories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;

class TicketRepository
{
    public function statistics(): array
    {
        return [
            'past_day' => Ticket::pastDay()->count(),
            'past_week' => Ticket::pastWeek()->count(),
            'past_month' => Ticket::pastMonth()->count(),
        ];
    }

    public function create(array $data): Ticket
    {
        return Ticket::create($data);
    }
}
