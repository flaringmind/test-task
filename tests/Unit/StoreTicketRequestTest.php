<?php

namespace Tests\Unit;

use App\Http\Requests\StoreTicketRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreTicketRequestTest extends TestCase
{
    public function test_rules_require_all_fields()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => '+1234567890',
            'subject' => 'Test',
            'text' => 'Message',
        ];

        $request = new StoreTicketRequest();

        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_invalid_phone_number_fails()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => 'invalid',
            'subject' => 'Test',
            'text' => 'Message',
        ];

        $request = new StoreTicketRequest();
        $validator = Validator::make($data, $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('phone_number', $validator->errors()->toArray());
    }
}
