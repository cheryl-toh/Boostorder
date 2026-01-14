<?php

namespace App\Modules\Register;

use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;

class RegisterUserLogic
{
    public function __construct(
        private UserRepository $userRepository,
    ) {
    }
    public function execute($request): JsonResponse {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string',
        ]);

        $user = $this->userRepository->create($request->all());

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['data' => $user, 'access_token' => $token], 201);
    }
}
