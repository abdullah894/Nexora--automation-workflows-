<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Automation N8N API",
 *     version="1.0.0",
 *     description="Automation N8N API Documentation"
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Local API Server"
 * )
 */
abstract class Controller
{
    /**
     * @OA\Get(
     *     path="/api/ping",
     *     tags={"System"},
     *     summary="API liveness",
     *
     *     @OA\Response(response="200", description="OK")
     * )
     */
    public function __swaggerOpenApiPlaceholder(): void
    {
        //
    }
}
