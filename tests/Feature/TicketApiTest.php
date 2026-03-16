<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_ticket_route()
    {
        $response = $this->postJson('/api/tickets', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => '+1234567890',
            'subject' => 'Subject',
            'text' => 'Message',
        ]);

        $response->assertStatus(200)->assertJsonStructure([
            'data' => [
                'id',
                'customer' => ['id', 'name', 'email', 'phone_number'],
                'subject',
                'text',
                'status',
                'created_at',
                'attachments'
            ]
        ]);
    }

    public function test_get_statistics_route()
    {
        $response = $this->getJson('/api/tickets/statistics');

        $response->assertStatus(200)->assertJsonStructure([
            'data' => [
                'past_day',
                'past_week',
                'past_month'
            ]
        ]);
    }
}
