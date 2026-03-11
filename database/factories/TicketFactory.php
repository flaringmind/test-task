<?php

namespace Database\Factories;

use App\Enums\TicketStatusEnum;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $customers = Customer::pluck('id');
        $status = fake()->randomElement([
            TicketStatusEnum::NEW,
            TicketStatusEnum::IN_PROGRESS,
            TicketStatusEnum::PROCESSED,
        ]);

        return [
            'customer_id' => $customers->random(),
            'subject' => fake()->sentence(nbWords: 5),
            'text' => fake()->paragraph(nbSentences: 5),
            'status' => $status,
            'manager_responded_at' =>
                $status === TicketStatusEnum::PROCESSED ? now()->addSeconds(rand(1, 1000000)) : null
        ];
    }
}
