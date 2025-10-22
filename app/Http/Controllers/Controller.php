<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
 * @OA\Info(
 *     title="Task Management API",
 *     version="1.0.0",
 *     description="RESTful API for task management with authentication and audit logging",
 *     @OA\Contact(
 *         email="support@taskmanagement.com"
 *     )
 * )
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     in="header",
 *     name="Authorization"
 * )
 */
}
