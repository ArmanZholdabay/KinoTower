<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Film;
use Illuminate\Http\Request;

class ReviewFilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Review::with(['film', 'user']);

        // Фильтрация по фильму
        if ($request->filled('film_id')) {
            $query->where('film_id', $request->film_id);
        }

        // Фильтрация по статусу одобрения
        if ($request->filled('is_approved')) {
            $query->where('is_approved', $request->is_approved == '1');
        }

        // Поиск по тексту отзыва
        if ($request->filled('search')) {
            $query->where('message', 'like', '%' . $request->search . '%');
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(15);
        $films = Film::orderBy('name')->get();

        return view('admin.reviews.index', compact('reviews', 'films'));
    }

    /**
     * Approve a review.
     */
    public function approve(Review $review)
    {
        try {
            $review->update(['is_approved' => true]);

            return redirect()
                ->route('admin.reviews.index', request()->query())
                ->with('success', 'Отзыв успешно одобрен');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.reviews.index', request()->query())
                ->with('error', 'Ошибка при одобрении отзыва: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        try {
            $review->delete();

            return redirect()
                ->route('admin.reviews.index', request()->query())
                ->with('success', 'Отзыв успешно удален');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.reviews.index', request()->query())
                ->with('error', 'Ошибка при удалении отзыва: ' . $e->getMessage());
        }
    }
}

