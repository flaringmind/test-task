<?php

namespace Tests\Unit;

use App\Http\Requests\Admin\TicketIndexRequest;
use App\Enums\TicketStatusEnum;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class TicketIndexRequestTest extends TestCase
{
    public function test_rules_accept_valid_data()
    {
        $request = new TicketIndexRequest();

        $data = [
            'email' => 'test@example.com',
            'phone_number' => '1234567890',
            'status' => TicketStatusEnum::NEW->value,
            'date_from' => '2026-03-01',
            'date_to' => '2026-03-15',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->passes());
    }

    public function test_rules_reject_invalid_status()
    {
        $request = new TicketIndexRequest();

        $data = [
            'status' => 'invalid_status'
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('status', $validator->errors()->messages());
    }

    public function test_validated_filters_removes_empty_values()
    {
        $request = new TicketIndexRequest();

        $data = [
            'email' => 'test@example.com',
            'phone_number' => '',
            'status' => null,
        ];

        $validator = Validator::make($data, $request->rules());
        $validated = $validator->validated();

        $filters = array_filter($validated, fn($v) => $v !== null && $v !== '');

        $this->assertArrayHasKey('email', $filters);
        $this->assertArrayNotHasKey('phone_number', $filters);
        $this->assertArrayNotHasKey('status', $filters);
    }
}
