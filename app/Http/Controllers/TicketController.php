<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(public TicketService $ticketService)
    {
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        $this->ticketService->storeTicket($request->validated(), $request->file('attachments'));
        return response()->json(['status' => 'Ticket created successfully'], 201);
    }
}
