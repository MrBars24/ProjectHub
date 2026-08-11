<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Delegates\AuthDelegate;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    protected AuthDelegate $authDelegate;

    public function __construct(AuthDelegate $authDelegate)
    {
        $this->authDelegate = $authDelegate;
    }

    /**
     * Handle an incoming login request.
     */
    public function __invoke(LoginRequest $request): JsonResponse
    {
        $response = $this->authDelegate->handleLogin($request->validated());

        return response()->json($response, 200);
    }
}