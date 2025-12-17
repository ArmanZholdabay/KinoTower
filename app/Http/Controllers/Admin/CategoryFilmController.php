<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Category;
use App\Models\CategoryFilm;
use Illuminate\Http\Request;

class CategoryFilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Film $film)
    {
        $film->load('categories');
        $availableCategories = Category::whereDoesntHave('films', function($query) use ($film) {
            $query->where('films.id', $film->id);
        })->orderBy('name')->get();

        return view('admin.category-films.index', compact('film', 'availableCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Film $film)
    {
        $categories = Category::whereDoesntHave('films', function($query) use ($film) {
            $query->where('films.id', $film->id);
        })->orderBy('name')->get();

        if ($categories->isEmpty()) {
            return redirect()
                ->route('admin.category-films.index', $film)
                ->with('info', 'Все доступные жанры уже добавлены к этому фильму');
        }

        return view('admin.category-films.form', compact('film', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Film $film)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
        ], [
            'category_id.required' => 'Выберите жанр',
            'category_id.exists' => 'Выбранный жанр не существует',
        ]);

        // Проверяем, не добавлен ли уже этот жанр
        if ($film->categories()->where('category_id', $validated['category_id'])->exists()) {
            return redirect()
                ->route('admin.category-films.index', $film)
                ->with('error', 'Этот жанр уже добавлен к фильму');
        }

        CategoryFilm::create([
            'film_id' => $film->id,
            'category_id' => $validated['category_id'],
        ]);

        return redirect()
            ->route('admin.category-films.index', $film)
            ->with('success', 'Жанр успешно добавлен к фильму');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Film $film, CategoryFilm $categoryFilm)
    {
        // Проверяем, что связь принадлежит этому фильму
        if ($categoryFilm->film_id !== $film->id) {
            return redirect()
                ->route('admin.category-films.index', $film)
                ->with('error', 'Ошибка: жанр не принадлежит этому фильму');
        }

        try {
            $categoryFilm->delete();
            
            return redirect()
                ->route('admin.category-films.index', $film)
                ->with('success', 'Жанр успешно удален у фильма');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.category-films.index', $film)
                ->with('error', 'Ошибка при удалении жанра: ' . $e->getMessage());
        }
    }
}

