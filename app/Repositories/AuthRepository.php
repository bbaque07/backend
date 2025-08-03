<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

class AuthRepository implements AuthRepositoryInterface
{
    public function register(array $data): JsonResponse
    {
        $user = User::create([
            'name' => $data['nombre'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'cliente'
        ]);

        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'user' => $user
        ], 201);
    }

    public function login(array $credentials): JsonResponse
    {
        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('AppToken')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    public function getProfile(): JsonResponse
    {
        return response()->json(auth()->user());
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = auth()->user();
        $user->phone = $request->input('phone');
        $user->photo = $request->input('photo');
        $user->save();

        return response()->json(['message' => 'Perfil actualizado']);
    }
}
