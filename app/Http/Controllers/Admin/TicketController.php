<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Filters\TicketFilter;
use App\Http\Requests\Admin\TicketIndexRequest;
use App\Http\Requests\Admin\TicketStatusUpdateRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(private TicketService $ticketService)
    {}

    public function index(TicketIndexRequest $request): View
    {
        $data = $request->validatedFilters();
        $tickets = $this->ticketService->getFilteredTickets($data);

        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('customer');

        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(TicketStatusUpdateRequest $request, Ticket $ticket)
    {
        $validated = $request->validated();

        $ticket->update([
            'status' => $validated['status'],
            'manager_responded_at' => now()
        ]);

        return back()->with('success','Статус заявки обновлён');
    }
}
