<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Ticket;
use App\Repositories\CustomerRepository;
use App\Repositories\MediaRepository;
use App\Repositories\TicketRepository;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function __construct(
        private CustomerRepository $customerRepository,
        private TicketRepository $ticketRepository,
        private MediaRepository $mediaRepository
    )
    {}

    public function getStatistics(): array
    {
        return $this->ticketRepository->statistics();
    }

    public function storeTicket(array $data, ?array $attachments = null): Ticket
    {
        $ticket = DB::transaction(function () use ($data) {
            $customer = $this->customerRepository->getOrCreate(
                ['phone_number' => $data['phone_number']],
                ['email' => $data['email'], 'name' => $data['name']]
            );

            return $this->ticketRepository->create([
                    'customer_id' => $customer->id,
                    'subject' => $data['subject'],
                    'text' => $data['text']
            ]);
        });

        if ($attachments) {
            $this->mediaRepository->addMediaToMediaCollection(
                $ticket,
                $attachments,
                'attachments'
            );
        }

        return $ticket->fresh();
    }
}
