<?php

namespace App\Services;

use App\Repositories\Interfaces\AuthRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthService
{
    protected $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function register(array $data): JsonResponse
    {
        return $this->authRepository->register($data);
    }

    public function login(array $credentials): JsonResponse
    {
        return $this->authRepository->login($credentials);
    }

    public function getProfile(): JsonResponse
    {
        return $this->authRepository->getProfile();
    }

    public function updateProfile(Request $request): JsonResponse
    {
        return $this->authRepository->updateProfile($request);
    }
}
