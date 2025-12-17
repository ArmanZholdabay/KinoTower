<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('parent')
            ->orderBy('name')
            ->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();
            
        return view('admin.categories.form', [
            'category' => new Category(),
            'parentCategories' => $parentCategories,
            'isEdit' => false
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'parent_id' => 'nullable|exists:categories,id',
        ], [
            'name.required' => 'Название категории обязательно для заполнения',
            'name.unique' => 'Категория с таким названием уже существует',
            'name.max' => 'Название не должно превышать 255 символов',
            'parent_id.exists' => 'Выбранная родительская категория не существует',
        ]);

        // Преобразуем пустую строку в null для parent_id
        if (empty($validated['parent_id'])) {
            $validated['parent_id'] = null;
        }

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Категория успешно добавлена');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();
            
        return view('admin.categories.form', [
            'category' => $category,
            'parentCategories' => $parentCategories,
            'isEdit' => true
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
        ], [
            'name.required' => 'Название категории обязательно для заполнения',
            'name.unique' => 'Категория с таким названием уже существует',
            'name.max' => 'Название не должно превышать 255 символов',
            'parent_id.exists' => 'Выбранная родительская категория не существует',
        ]);

        // Проверка на циклическую зависимость
        if ($validated['parent_id'] == $category->id) {
            return back()
                ->withInput()
                ->with('error', 'Категория не может быть родительской для самой себя');
        }

        // Преобразуем пустую строку в null для parent_id
        if (empty($validated['parent_id'])) {
            $validated['parent_id'] = null;
        }

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Категория успешно обновлена');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            // Проверяем, есть ли дочерние категории
            if ($category->children()->count() > 0) {
                return redirect()
                    ->route('admin.categories.index')
                    ->with('error', 'Невозможно удалить категорию, так как у нее есть дочерние категории');
            }

            $category->delete();
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Категория успешно удалена');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Ошибка при удалении категории. Возможно, она используется в фильмах.');
        }
    }
}

