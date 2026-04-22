<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;


    // Register user baru dengan memvalidasi input, membuat user baru, dan menghasilkan token untuk autentikasi
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'kasir', // Set default role to 'kasir'
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
        ], ' User registered successfully', 201);
    }



    // Login user dengan memeriksa email dan password, jika valid maka buat token baru untuk autentikasi
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->errorResponse('Invalid Email or Password', 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
        ], 'Login successful', 200);

    }

    //Menampilkan data user yang sedang login / profile
    public function profile(Request $request)
    {
        return $this->successResponse($request->user());

    }


    // Update user logout dengan menghapus token yang sedang digunakan
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete(); // log out user dengan menghapus token yang sedang digunakan
        return $this->successResponse(null, 'Logout successful!');

    }
   }
