<?php

namespace App\Modules\Login;

use App\Models\User;
use App\Repositories\UserRepository;
use GuzzleHttp\Psr7\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LoginUserLogic
{

    public function __construct(
        private UserRepository $userRepository,
    ) {
    }
    public function execute($request): JsonResponse {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!auth()->attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = $this->userRepository->findByEmail($request->email);

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['data' => $user, 'access_token' => $token], 200);
    }
}
