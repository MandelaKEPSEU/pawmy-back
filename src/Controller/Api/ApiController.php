<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class ApiController extends AppController
{
    protected function getJwtSecret(): string
    {
        return env('JWT_SECRET', 'fallback_secret_for_local_dev_only');
    }

    protected function jsonResponse(array $data, int $status = 200)
    {
        return $this->response
            ->withType('application/json')
            ->withStatus($status)
            ->withStringBody(
                json_encode(
                    $data,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                )
            );
    }

    protected function getUserFromToken(): ?array
    {
        $header = $this->request->getHeaderLine('Authorization');

        if (
            empty($header) ||
            !str_starts_with($header, 'Bearer ')
        ) {
            return null;
        }

        $token = str_replace('Bearer ', '', $header);

        try {
            $decoded = JWT::decode(
                $token,
                new Key($this->getJwtSecret(), 'HS256')
            );

            return (array)$decoded->user;
        } catch (\Throwable $e) {
            return null;
        }
    }
}