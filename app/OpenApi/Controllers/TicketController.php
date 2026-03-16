<?php

namespace App\OpenApi\Controllers;

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: "Tickets",
    description: "API для работы с заявками"
)]
#[OA\PathItem(
    path: "/api/tickets"
)]
class TicketController
{
    #[OA\Get(
        path: "/api/tickets/statistics",
        summary: "Получить статистику заявок",
        tags: ["Tickets"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Статистика заявок",
                content: new OA\JsonContent(ref: "#/components/schemas/TicketStatistics")
            )
        ]
    )]
    public function statistics()
    {
    }

    #[OA\Post(
        path: "/api/tickets",
        summary: "Создание заявки",
        tags: ["Tickets"],
        requestBody: new OA\RequestBody(ref: "#/components/requestBodies/StoreTicketRequest"),
        responses: [
            new OA\Response(
                response: 200,
                description: "Созданная заявка",
                content: new OA\JsonContent(
                    ref: "#/components/schemas/TicketSchema"
                )
            ),
            new OA\Response(
                response: 429,
                description: "Превышен лимит заявок",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "errors",
                            type: "object",
                            properties: [
                                new OA\Property(
                                    property: "ratelimit",
                                    type: "array",
                                    items: new OA\Items(type: "string"),
                                    example: ["Вы уже отправляли заявку за последние 24 часа"]
                                )
                            ]
                        )
                    ]
                )
            )
        ]
    )]
    public function store()
    {
    }
}
