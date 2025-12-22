<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $page = max(1, (int) $request->get('page', 1));
        $size = max(1, min(100, (int) $request->get('size', 10)));
        $sortBy = $request->get('sortBy', 'name');
        $sortDir = $request->get('sortDir', 'asc');
        $category = (int) $request->get('category', 0);
        $country = (int) $request->get('country', 0);
        $search = $request->get('search');

        // Validate sortBy
        if (!in_array($sortBy, ['name', 'year', 'rating'])) {
            $sortBy = 'name';
        }

        // Validate sortDir
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'asc';
        }

        $query = Film::with(['country', 'categories']);

        // Apply filters
        if ($category > 0) {
            $query->whereHas('categories', function ($q) use ($category) {
                $q->where('categories.id', $category);
            });
        }

        if ($country > 0) {
            $query->where('country_id', $country);
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Handle sorting
        if ($sortBy === 'rating') {
            $query->withAvg('ratings', 'ball')
                ->orderByRaw('(SELECT AVG(ball) FROM ratings WHERE ratings.film_id = films.id) ' . ($sortDir === 'desc' ? 'DESC' : 'ASC'));
        } elseif ($sortBy === 'year') {
            $query->orderBy('year_of_issue', $sortDir);
        } else {
            $query->orderBy('name', $sortDir);
        }

        $total = $query->count();
        $films = $query->skip(($page - 1) * $size)
            ->take($size)
            ->get();

        // Format response
        $filmsData = $films->map(function ($film) {
            $ratingAvg = $film->ratings()->avg('ball') ?? 0;
            $reviewCount = $film->reviews()->count();

            return [
                'id' => $film->id,
                'name' => $film->name,
                'duration' => $film->duration,
                'year_of_issue' => $film->year_of_issue,
                'age' => $film->age,
                'link_img' => $film->link_img,
                'link_kinopoisk' => $film->link_kinopoisk,
                'link_video' => $film->link_video,
                'created_at' => $film->created_at->format('Y-m-d\TH:i:s.v\Z'),
                'country' => [
                    'id' => $film->country->id,
                    'name' => $film->country->name,
                ],
                'categories' => $film->categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                    ];
                })->toArray(),
                'ratingAvg' => round($ratingAvg, 1),
                'reviewCount' => $reviewCount,
            ];
        });

        return response()->json([
            'page' => $page,
            'size' => $filmsData->count(),
            'total' => $total,
            'films' => $filmsData->toArray(),
        ], 200);
    }

    public function show($id)
    {
        $film = Film::with(['country', 'categories'])->find($id);

        if (!$film) {
            return response()->json([
                'message' => 'Film not found'
            ], 404);
        }

        $ratingAvg = $film->ratings()->avg('ball') ?? 0;
        $reviewCount = $film->reviews()->count();

        return response()->json([
            'id' => $film->id,
            'name' => $film->name,
            'duration' => $film->duration,
            'year_of_issue' => $film->year_of_issue,
            'age' => $film->age,
            'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk,
            'link_video' => $film->link_video,
            'created_at' => $film->created_at->format('Y-m-d\TH:i:s.v\Z'),
            'country' => [
                'id' => $film->country->id,
                'name' => $film->country->name,
            ],
            'categories' => $film->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                ];
            })->toArray(),
            'ratingAvg' => round($ratingAvg, 1),
            'reviewCount' => $reviewCount,
        ], 200);
    }
}

