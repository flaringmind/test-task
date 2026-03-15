<?php

namespace App\Repositories;

use App\Contracts\FilterInterface;
use App\Models\Ticket;
use Illuminate\Pagination\LengthAwarePaginator;

class TicketRepository
{
    public function getFilteredTickets(FilterInterface $filter): LengthAwarePaginator
    {
        return Ticket::query()
            ->with('customer')
            ->filter($filter)
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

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
