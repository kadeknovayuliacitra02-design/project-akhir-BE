<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function register(Request $request)
    {
        $user = User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
            'confirmation_password'=> Hash::make($request->password)
        ]);
        $token = $user->createToken($request->tokenName)->plainTextToken;
        return response()->json([
            "data" => [
                "message" => "register berhasil",
                "user" => $user,
                "token" => $token
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                "email" => ['the provided credentials are incorect.'],
            ]);

        }
        $token = $user->createToken($request->tokenName)->plainTextToken;
        return response()->json([
            "data" => [
                "message" => "login berhasil",
                "token" => $token
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function logout( Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successful'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function me(){
        return  response()->json([
            'user' => Auth::user()
        ]);
    }
}
