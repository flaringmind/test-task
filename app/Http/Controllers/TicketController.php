<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Http\Resources\TicketStatisticsResource;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(public TicketService $ticketService)
    {
    }

    public function statistics(): TicketStatisticsResource
    {
        return new TicketStatisticsResource(
            $this->ticketService->getStatistics()
        );
    }

    public function store(StoreTicketRequest $request): TicketResource | JsonResponse
    {
        try {
            $ticket = $this->ticketService->storeTicket($request->validated(), $request->file('attachments'));

            return new TicketResource($ticket);
        } catch (\DomainException $e) {
            return response()->json([
                'errors' => [
                    'ratelimit' => [ $e->getMessage() ]
                ]
            ], 429);
        }
    }
}
