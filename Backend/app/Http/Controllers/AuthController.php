<?php

namespace App\Http\Controllers;

use App\Modules\Login\LoginUserLogic;
use App\Modules\Register\RegisterUserLogic;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request) {
        $registerUserLogic = new RegisterUserLogic(new UserRepository);
        return $registerUserLogic->execute($request);
    }

    public function login(Request $request) {
        $loginUserLogic = new LoginUserLogic(new UserRepository);
        return $loginUserLogic->execute($request);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully'], 200);
    }
}
