<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Filters\TicketFilter;
use App\Models\Ticket;
use App\Repositories\CustomerRepository;
use App\Repositories\MediaRepository;
use App\Repositories\TicketRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function __construct(
        private CustomerRepository $customerRepository,
        private TicketRepository $ticketRepository,
        private MediaRepository $mediaRepository
    )
    {}

    public function getFilteredTickets(array $data): LengthAwarePaginator
    {
        //$filter = app(TicketFilter::class, ['data' => $data]);
        $filter = new TicketFilter($data);

        return $this->ticketRepository->getFilteredTickets($filter);
    }

    public function getStatistics(): array
    {
        return $this->ticketRepository->statistics();
    }

    public function storeTicket(array $data, ?array $attachments = null): Ticket
    {
        $ticketExists = $this->ticketRepository->hasCustomerSentTicketInPastDay($data);

        if ($ticketExists) {
            throw new \DomainException('Вы уже отправляли заявку за последние 24 часа');
        }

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
