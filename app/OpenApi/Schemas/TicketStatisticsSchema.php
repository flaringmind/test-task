<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TicketStatistics",
    type: "object"
)]
class TicketStatisticsSchema
{
    #[OA\Property(example: 5)]
    public int $past_day;

    #[OA\Property(example: 20)]
    public int $past_week;

    #[OA\Property(example: 80)]
    public int $past_month;
}
