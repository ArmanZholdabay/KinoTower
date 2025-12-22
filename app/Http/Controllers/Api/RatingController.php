<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RatingController extends Controller
{
    public function store(Request $request, $user_id)
    {
        $user = User::find($user_id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // Check if authenticated user matches the user-id
        if ($request->user()->id != $user_id) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'film_id' => 'required|exists:films,id',
            'ball' => 'required|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Check if rating already exists
        $existingRating = Rating::where('film_id', $request->film_id)
            ->where('user_id', $user_id)
            ->first();

        if ($existingRating) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist'
            ], 401);
        }

        $rating = Rating::create([
            'film_id' => $request->film_id,
            'user_id' => $user_id,
            'ball' => $request->ball,
        ]);

        $rating->load('film');

        return response()->json([
            'id' => $rating->id,
            'film' => [
                'id' => $rating->film->id,
                'name' => $rating->film->name,
            ],
            'score' => $rating->ball,
            'created_at' => $rating->created_at->format('Y-m-d\TH:i:s.v\Z'),
        ], 201);
    }

    public function index(Request $request, $user_id)
    {
        $user = User::find($user_id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $ratings = Rating::where('user_id', $user_id)
            ->with('film')
            ->get();

        $ratingsData = $ratings->map(function ($rating) {
            return [
                'id' => $rating->id,
                'film' => [
                    'id' => $rating->film->id,
                    'name' => $rating->film->name,
                ],
                'score' => $rating->ball,
                'created_at' => $rating->created_at->format('Y-m-d\TH:i:s.v\Z'),
            ];
        });

        return response()->json([
            'ratings' => $ratingsData->toArray()
        ], 200);
    }

    public function destroy(Request $request, $user_id, $id)
    {
        $user = User::find($user_id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $rating = Rating::where('id', $id)
            ->where('user_id', $user_id)
            ->first();

        if (!$rating) {
            return response()->json([
                'message' => 'Rating not found'
            ], 404);
        }

        // Check if authenticated user matches the user-id
        if ($request->user()->id != $user_id) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Unauthorized'
            ], 403);
        }

        $rating->delete();

        return response()->noContent(204);
    }
}

