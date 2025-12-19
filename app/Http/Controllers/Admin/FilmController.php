<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Country;
use App\Models\Category;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Film::with(['country', 'categories', 'ratings']);

        // Фильтрация по стране
        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        // Фильтрация по жанру
        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        // Поиск по названию
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $films = $query->orderBy('created_at', 'desc')->paginate(15);
        $countries = Country::orderBy('name')->get();
        $categories = Category::whereNull('parent_id')->orderBy('name')->get();

        return view('admin.films.index', compact('films', 'countries', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::orderBy('name')->get();
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('name')->get();

        return view('admin.films.form', [
            'film' => new Film(),
            'countries' => $countries,
            'categories' => $categories,
            'isEdit' => false
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'duration' => 'required|integer|min:1',
            'year_of_issue' => 'required|integer|min:1901|max:2155',
            'age' => 'required|integer|min:0|max:21',
            'link_img' => 'nullable|url|max:500',
            'link_kinopoisk' => 'nullable|url|max:500',
            'link_video' => 'nullable|url|max:500',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
        ], [
            'name.required' => 'Название фильма обязательно для заполнения',
            'name.max' => 'Название не должно превышать 255 символов',
            'country_id.required' => 'Выберите страну',
            'country_id.exists' => 'Выбранная страна не существует',
            'duration.required' => 'Укажите длительность фильма',
            'duration.integer' => 'Длительность должна быть числом',
            'duration.min' => 'Длительность должна быть больше 0',
            'year_of_issue.required' => 'Укажите год выпуска',
            'year_of_issue.integer' => 'Год должен быть числом',
            'year_of_issue.min' => 'Год не может быть меньше 1901',
            'year_of_issue.max' => 'Год не может быть больше 2155',
            'age.required' => 'Укажите возрастное ограничение',
            'age.integer' => 'Возраст должен быть числом',
            'age.min' => 'Возраст не может быть меньше 0',
            'age.max' => 'Возраст не может быть больше 21',
            'link_img.url' => 'Укажите корректный URL для изображения',
            'link_kinopoisk.url' => 'Укажите корректный URL для Кинопоиска',
            'link_video.url' => 'Укажите корректный URL для видео',
        ]);

        $film = Film::create($validated);

        // Привязываем категории (жанры)
        if ($request->has('categories')) {
            $film->categories()->sync($request->categories);
        }

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Фильм успешно добавлен');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Film $film)
    {
        $countries = Country::orderBy('name')->get();
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('name')->get();

        return view('admin.films.form', [
            'film' => $film,
            'countries' => $countries,
            'categories' => $categories,
            'isEdit' => true
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'duration' => 'required|integer|min:1',
            'year_of_issue' => 'required|integer|min:1901|max:2155',
            'age' => 'required|integer|min:0|max:21',
            'link_img' => 'nullable|url|max:500',
            'link_kinopoisk' => 'nullable|url|max:500',
            'link_video' => 'nullable|url|max:500',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
        ], [
            'name.required' => 'Название фильма обязательно для заполнения',
            'name.max' => 'Название не должно превышать 255 символов',
            'country_id.required' => 'Выберите страну',
            'country_id.exists' => 'Выбранная страна не существует',
            'duration.required' => 'Укажите длительность фильма',
            'duration.integer' => 'Длительность должна быть числом',
            'duration.min' => 'Длительность должна быть больше 0',
            'year_of_issue.required' => 'Укажите год выпуска',
            'year_of_issue.integer' => 'Год должен быть числом',
            'year_of_issue.min' => 'Год не может быть меньше 1901',
            'year_of_issue.max' => 'Год не может быть больше 2155',
            'age.required' => 'Укажите возрастное ограничение',
            'age.integer' => 'Возраст должен быть числом',
            'age.min' => 'Возраст не может быть меньше 0',
            'age.max' => 'Возраст не может быть больше 21',
            'link_img.url' => 'Укажите корректный URL для изображения',
            'link_kinopoisk.url' => 'Укажите корректный URL для Кинопоиска',
            'link_video.url' => 'Укажите корректный URL для видео',
        ]);

        $film->update($validated);

        // Обновляем категории (жанры)
        if ($request->has('categories')) {
            $film->categories()->sync($request->categories);
        } else {
            $film->categories()->sync([]);
        }

        return redirect()
            ->route('admin.films.index')
            ->with('success', 'Фильм успешно обновлен');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Film $film)
    {
        try {
            $film->categories()->detach();
            $film->delete();

            return redirect()
                ->route('admin.films.index')
                ->with('success', 'Фильм успешно удален');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.films.index')
                ->with('error', 'Ошибка при удалении фильма: ' . $e->getMessage());
        }
    }
}
