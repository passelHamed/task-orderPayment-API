<?php

namespace App\Repositories;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\ApiResponse;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthRepository implements AuthRepositoryInterface
{
    public function login(array $data)
    {
        try {
            if (! $token = Auth::attempt($data)) {
                return ApiResponse::error('Invalid credentials', 401);
            }

            return $this->respondWithToken($token, Auth::user());
        } catch (Exception $e) {
            return ApiResponse::error('Login failed', 500, $e->getMessage());
        }
    }

    public function register(array $data)
    {
        try {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $token = JWTAuth::fromUser($user);

            return $this->respondWithToken($token, $user, 'User registered successfully');
        } catch (Exception $e) {
            return ApiResponse::error('Registration failed', 500, $e->getMessage());
        }
    }

    public function logout()
    {
        try {
            Auth::logout();
            return ApiResponse::success([], 'Successfully logged out');
        } catch (Exception $e) {
            return ApiResponse::error('Logout failed', 500, $e->getMessage());
        }
    }

    public function refresh()
    {
        try {
            $newToken = Auth::refresh();

            return $this->respondWithToken($newToken, Auth::user(), 'Token refreshed successfully');
        } catch (Exception $e) {
            return ApiResponse::error('Token refresh failed', 401, $e->getMessage());
        }
    }

    public function me()
    {
        try {
            $user = Auth::user();

            if (! $user) {
                return ApiResponse::error('User not authenticated', 401);
            }

            return ApiResponse::success(
                new UserResource($user),
                'User profile fetched successfully'
            );
        } catch (Exception $e) {
            return ApiResponse::error('Unable to fetch user profile', 500, $e->getMessage());
        }
    }

    protected function respondWithToken($token, $user, $message = 'Authenticated successfully')
    {
        return ApiResponse::success([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => Auth::factory()->getTTL() * 60,
            'user'         => new UserResource($user),
        ], $message);
    }
}
