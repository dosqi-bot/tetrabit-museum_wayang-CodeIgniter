<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    public function login()
    {
        $data = $this->request->getJSON(true);

        $username = $data['username'] ?? null;
        $password = $data['password'] ?? null;

        if (!$username || !$password) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Username and password required',
                'data' => null
            ]);
        }

        $admin = $this->adminModel
            ->where('username', $username)
            ->first();

        if (!$admin || !password_verify($password, $admin['password'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Invalid credentials',
                'data' => null
            ]);
        }

        $issuedAt = time();
        $expire = $issuedAt + 60 * 60;

        $payload = [
            'iss' => 'museum-wayang-api',
            'sub' => $admin['id'],
            'username' => $admin['username'],
            'iat' => $issuedAt,
            'exp' => $expire
        ];

        $token = JWT::encode(
            $payload,
            env('JWT_SECRET'),
            'HS256'
        );

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Login success',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => env('JWT_EXPIRE'),
                'admin' => [
                    'id' => $admin['id'],
                    'username' => $admin['username']
                ]
            ]
        ]);
    }
}
