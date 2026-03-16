<?php

namespace App\OpenApi\RequestBodies;

use OpenApi\Attributes as OA;

#[OA\RequestBody(
    request: "StoreTicketRequest",
    required: true,
    content: new OA\MediaType(
        mediaType: "multipart/form-data",
        schema: new OA\Schema(
            required: ["name", "email", "phone_number", "subject", "text"],
            properties: [
                new OA\Property(
                    property: "name",
                    type: "string",
                    example: "John Doe"
                ),
                new OA\Property(
                    property: "email",
                    type: "string",
                    example: "john@doe.com"
                ),
                new OA\Property(
                    property: "phone_number",
                    type: "string",
                    example: "+111234567890"
                ),
                new OA\Property(
                    property: "subject",
                    type: "string",
                    example: "User cannot login"
                ),
                new OA\Property(
                    property: "text",
                    type: "string",
                    example: "User cannot login"
                ),
                new OA\Property(
                    property: "attachments",
                    type: "array",
                    items: new OA\Items(
                        type: "string",
                        format: "binary"
                    )
                )
            ]
        )
    )
)]
class StoreTicketRequest {}
