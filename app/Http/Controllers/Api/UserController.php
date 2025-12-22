<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function show($id)
    {
        $user = User::with('gender')->find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $reviewCount = $user->reviews()->count();
        $ratingCount = $user->ratings()->count();

        return response()->json([
            'id' => $user->id,
            'fio' => $user->fio,
            'email' => $user->email,
            'birthday' => $user->birthday ? $user->birthday->format('Y-m-d') : null,
            'gender' => [
                'id' => $user->gender->id,
                'name' => $user->gender->name,
            ],
            'reviewCount' => $reviewCount,
            'ratingCount' => $ratingCount,
        ], 200);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'fio' => 'required|string|min:2|max:150',
            'email' => 'required|email|min:4|max:50|unique:users,email,' . $user->id,
            'birthday' => 'required|date',
            'gender_id' => 'required|exists:genders,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $user->update([
            'fio' => $request->fio,
            'email' => $request->email,
            'birthday' => $request->birthday,
            'gender_id' => $request->gender_id,
        ]);

        return response()->json([
            'status' => 'success'
        ], 200);
    }

    public function destroy(Request $request)
    {
        $user = $request->user();
        $user->delete();

        return response()->noContent(204);
    }
}

