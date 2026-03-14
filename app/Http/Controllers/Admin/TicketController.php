<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::query()
            ->with('customer')
            ->paginate(10);
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('customer');
        return view('admin.tickets.show', compact('ticket'));
    }

    public function update(Ticket $ticket, Request $request)
    {
//        $ticket = Ticket::find($ticket->id);
//        return view('admin.tickets.show', compact('ticket'));
    }
}
