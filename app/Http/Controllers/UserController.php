<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Services\AuthService;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register (RegisterUserRequest $register)
    {
        try{
            $data = $register->validated();
           
            $user = $this->authService->register($data);
            
            return response()->json(['user' => $user], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
        
    }
public function login(LoginUserRequest $request)
{
    $credentials = $request->validated();

    $result = $this->authService->login($credentials);

    if (!$result) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    return response()->json([
        'message' => 'Login successful',
        'user'    => $result['user'],
        'token'   => $result['token'],
    ]);
}
}
