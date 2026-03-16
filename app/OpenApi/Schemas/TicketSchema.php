<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TicketSchema",
    type: "object",
    properties: [
        new OA\Property(
            property: "data",
            type: "object",
            properties: [
                new OA\Property(property: "id", type: "integer", example: 95),
                new OA\Property(
                    property: "customer",
                    type: "object",
                    properties: [
                        new OA\Property(property: "id", type: "integer", example: 40),
                        new OA\Property(property: "name", type: "string", example: "Delilah Frank"),
                        new OA\Property(property: "email", type: "string", example: "sakomasoti@mailinator.com"),
                        new OA\Property(property: "phone_number", type: "string", example: "+15277799732"),
                    ]
                ),
                new OA\Property(
                    property: "attachments",
                    type: "array",
                    items: new OA\Items(type: "string", format: "binary"),
                    example: []
                ),
                new OA\Property(property: "subject", type: "string", example: "Nostrud autem quaerat ea quasi facilis magnam magn"),
                new OA\Property(property: "text", type: "string", example: "Rem exercitation in dolor et proident rerum sit"),
                new OA\Property(property: "status", type: "string", example: "new"),
                new OA\Property(property: "created_at", type: "string", format: "date-time", example: "2026-03-16T17:29:15.000000Z")
            ]
        )
    ]
)]
class TicketSchema {}
