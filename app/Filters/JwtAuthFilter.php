<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');

        if (!$header) {
            return apiResponse(false, 'Token required', null, 401);
        }

        $token = explode(' ', $header)[1] ?? null;

        try {
            JWT::decode(
                $token,
                new Key(env('JWT_SECRET'), 'HS256')
            );
        } catch (\Exception $e) {
            return apiResponse(false, 'Invalid token', null, 401);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
