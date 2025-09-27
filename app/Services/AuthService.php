<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    protected UserRepository $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    /**
     * Register a new user
     */
    public function register(array $data)
    {
        
        $rules = [
            'full_name'    => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'phone_number' => 'required|string|unique:users,phone_number',
            'address'      => 'nullable|string|max:500',
            'password'     => 'required|string|min:6',
            'image'        => 'nullable|file|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

       
        if (!empty($data['image']) && is_object($data['image'])) {
            $path = $data['image']->store('users', 'public');
            $data['image'] = $path;
        } else {
            unset($data['image']);
        }

        $user = $this->userRepo->create($data);
        
      $user->image_url = $user->image ? asset('storage/' . $user->image) : null;
return response()->json(['user' => $user]);

        return $user;
    }

    /**
     * Login user and return JWT token
     */
public function login(array $credentials)
{
    $user = $this->userRepo->findByEmail($credentials['email']);
    
    if (!$user) {
        throw new \Exception('User not found');
    }

    if (!Hash::check($credentials['password'], $user->password)) {
        throw new \Exception('Password does not match');
    }

    $token = JWTAuth::fromUser($user);

    // Do NOT return JsonResponse here
    $user->image = $user->image ? asset('storage/' . $user->image) : null;

    return [
        'user' => $user,
        'token' => $token
    ];
}




}
