<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\Film;
use Illuminate\Http\Request;

class RatingFilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Rating::with(['film', 'user']);

        // Фильтрация по фильму
        if ($request->filled('film_id')) {
            $query->where('film_id', $request->film_id);
        }

        // Фильтрация по оценке
        if ($request->filled('ball')) {
            $query->where('ball', $request->ball);
        }

        $ratings = $query->orderBy('created_at', 'desc')->paginate(15);
        $films = Film::orderBy('name')->get();

        return view('admin.ratings.index', compact('ratings', 'films'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rating $rating)
    {
        try {
            $rating->delete();

            return redirect()
                ->route('admin.ratings.index', request()->query())
                ->with('success', 'Оценка успешно удалена');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.ratings.index', request()->query())
                ->with('error', 'Ошибка при удалении оценки: ' . $e->getMessage());
        }
    }
}

