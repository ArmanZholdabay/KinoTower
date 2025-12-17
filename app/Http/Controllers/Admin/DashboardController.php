<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $data = [
            'filmsCount' => Film::count(),
            'usersCount' => User::count(),
            'reviewsCount' => Review::count(),
            'categoriesCount' => Category::count(),
            'recentReviews' => Review::with(['film', 'user'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('admin.index', $data);
    }
}

