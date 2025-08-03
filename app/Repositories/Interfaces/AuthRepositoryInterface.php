<?php

namespace App\Repositories\Interfaces;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

interface AuthRepositoryInterface
{
    public function register(array $data): JsonResponse;
    public function login(array $credentials): JsonResponse;
    public function updateProfile(Request $request): JsonResponse;
    public function getProfile(): JsonResponse;
}
