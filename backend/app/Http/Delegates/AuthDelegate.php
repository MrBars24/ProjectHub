<?php

namespace App\Http\Delegates;

use App\Services\AuthService;

class AuthDelegate
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Delegate login process and shape the response structure.
     */
    public function handleLogin(array $data): array
    {
        $result = $this->authService->login($data);

        return [
            'status' => 'success',
            'message' => 'Logged in successfully',
            'data' => [
                'user' => $result['user'],
                'token' => $result['access_token'],
                'token_type' => $result['token_type'],
            ]
        ];
    }
}