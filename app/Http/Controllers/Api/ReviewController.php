<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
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
            'message' => 'required|string|min:4|max:1024',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'invalid',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $review = Review::create([
            'film_id' => $request->film_id,
            'user_id' => $user_id,
            'message' => $request->message,
            'is_approved' => 0,
        ]);

        $review->load('film');

        return response()->json([
            'id' => $review->id,
            'film' => [
                'id' => $review->film->id,
                'name' => $review->film->name,
            ],
            'message' => $review->message,
            'is_approved' => (int) $review->is_approved,
            'created_at' => $review->created_at->format('Y-m-d\TH:i:s.v\Z'),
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

        $reviews = Review::where('user_id', $user_id)
            ->with('film')
            ->get();

        $reviewsData = $reviews->map(function ($review) {
            return [
                'id' => $review->id,
                'film' => [
                    'id' => $review->film->id,
                    'name' => $review->film->name,
                ],
                'message' => $review->message,
                'is_approved' => (int) $review->is_approved,
                'created_at' => $review->created_at->format('Y-m-d\TH:i:s.v\Z'),
            ];
        });

        return response()->json([
            'reviews' => $reviewsData->toArray()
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

        $review = Review::where('id', $id)
            ->where('user_id', $user_id)
            ->first();

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }

        // Check if authenticated user matches the user-id
        if ($request->user()->id != $user_id) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Unauthorized'
            ], 403);
        }

        $review->delete();

        return response()->noContent(204);
    }
}

