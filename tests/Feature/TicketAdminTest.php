<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->manager = User::factory()->create();
    }

    public function test_guest_cannot_access_admin_tickets()
    {
        $response = $this->get(route('admin.tickets.index'));
        $response->assertRedirect('/login');
    }

    public function test_manager_can_access_ticket_index()
    {
        $response = $this->actingAs($this->manager)
            ->get(route('admin.tickets.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tickets.index');
    }

    public function test_manager_can_view_ticket()
    {
        Customer::factory()->create();
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($this->manager)
            ->get(route('admin.tickets.show', $ticket));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tickets.show');
        $response->assertViewHas('ticket', $ticket);
    }

    public function test_manager_can_update_ticket_status()
    {
        Customer::factory()->create();
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($this->manager)
            ->patch(route('admin.tickets.update-status', $ticket), [
                'status' => 'in_progress',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Статус заявки обновлён');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'in_progress',
        ]);
    }
}
