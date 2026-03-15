<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Filters\TicketFilter;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->all();

        $filter = new TicketFilter($data);
        $tickets = Ticket::query()
            ->with('customer')
            ->filter($filter)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('customer');

        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => ['required','in:new,in_progress,processed']
        ]);

        $ticket->update([
            'status' => $validated['status'],
            'manager_responded_at' => now()
        ]);

        return back()->with('success','Статус заявки обновлён');
    }
}
