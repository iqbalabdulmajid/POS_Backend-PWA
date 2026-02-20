<?php

namespace App\Http;

use OpenApi\Attributes as OA;

#[OA\Info(version: "1.0.0", title: "POS API Documentation")]
#[OA\Server(url: "http://localhost:8000/api/v1", description: "Local Development Server")]
class Swagger
{
    #[OA\Get(path: "/health", summary: "Health Check")]
    #[OA\Response(response: 200, description: "OK")]
    public function health() {}
}
