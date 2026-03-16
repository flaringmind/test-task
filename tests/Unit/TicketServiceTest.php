<?php

namespace Tests\Unit;

use App\Models\Ticket;
use App\Models\Customer;
use App\Repositories\CustomerRepository;
use App\Repositories\TicketRepository;
use App\Repositories\MediaRepository;
use App\Services\TicketService;
use Tests\TestCase;
use Mockery;

class TicketServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_store_ticket_creates_ticket_with_new_customer()
    {
        $customerRepo = Mockery::mock(CustomerRepository::class);
        $ticketRepo = Mockery::mock(TicketRepository::class);
        $mediaRepo = Mockery::mock(MediaRepository::class);

        $customer = new Customer([
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => '+1234567890',
        ]);

        $ticket = Mockery::mock(Ticket::class)->makePartial();
        $ticket->customer_id = $customer->id;
        $ticket->subject = 'Test Subject';
        $ticket->text = 'Test message';

        $ticket->shouldReceive('fresh')->once()->andReturn($ticket);

        $customerRepo->shouldReceive('getOrCreate')->once()->andReturn($customer);
        $ticketRepo->shouldReceive('hasCustomerSentTicketInPastDay')->once()->andReturn(false);
        $ticketRepo->shouldReceive('create')->once()->andReturn($ticket);
        $mediaRepo->shouldNotReceive('addMediaToMediaCollection');

        $service = new TicketService($customerRepo, $ticketRepo, $mediaRepo);

        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => '+1234567890',
            'subject' => 'Test Subject',
            'text' => 'Test message',
        ];

        $result = $service->storeTicket($data);

        $this->assertInstanceOf(Ticket::class, $result);
        $this->assertEquals($customer->id, $result->customer_id);
        $this->assertEquals('Test Subject', $result->subject);
        $this->assertEquals('Test message', $result->text);
    }

    public function test_store_ticket_throws_exception_if_ticket_exists()
    {
        $customerRepo = Mockery::mock(CustomerRepository::class);
        $ticketRepo = Mockery::mock(TicketRepository::class);
        $mediaRepo = Mockery::mock(MediaRepository::class);

        $ticketRepo->shouldReceive('hasCustomerSentTicketInPastDay')
            ->once()
            ->andReturn(true);

        $service = new TicketService($customerRepo, $ticketRepo, $mediaRepo);

        $this->expectException(\DomainException::class);

        $service->storeTicket([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => '+1234567890',
            'subject' => 'Test',
            'text' => 'Message',
        ]);
    }
}
