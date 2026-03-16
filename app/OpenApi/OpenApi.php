<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Ticket API",
    description: "API для работы с заявками"
)]

#[OA\Server(
    url: "/api",
    description: "API Server"
)]

class OpenApi
{
}
