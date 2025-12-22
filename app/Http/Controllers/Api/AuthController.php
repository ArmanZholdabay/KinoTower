<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fio' => 'required|string|min:2|max:150',
            'email' => 'required|email|min:4|max:50|unique:users',
            'password' => 'required|string|min:6|max:65536',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ], 422);
        }

        // gender_id is required in DB, so we use default value 1 if not provided
        // User can update it later via PUT /api/v1/users
        $user = User::create([
            'fio' => $request->fio,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'gender_id' => $request->gender_id ?? 1, // Default to first gender
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'id' => $user->id,
            'fio' => $user->fio
        ], 201);
    }

    public function signin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|min:4|max:50',
            'password' => 'required|string|min:6|max:65536',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'id' => $user->id,
            'fio' => $user->fio
        ], 200);
    }

    public function signout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success'
        ], 200);
    }
}
