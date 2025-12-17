<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::orderBy('name')->paginate(20);
        return view('admin.countries.index', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.countries.form', [
            'country' => new Country(),
            'isEdit' => false
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries,name',
        ], [
            'name.required' => 'Название страны обязательно для заполнения',
            'name.unique' => 'Страна с таким названием уже существует',
            'name.max' => 'Название не должно превышать 255 символов',
        ]);

        Country::create($validated);

        return redirect()
            ->route('admin.countries.index')
            ->with('success', 'Страна успешно добавлена');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country)
    {
        return view('admin.countries.form', [
            'country' => $country,
            'isEdit' => true
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:countries,name,' . $country->id,
        ], [
            'name.required' => 'Название страны обязательно для заполнения',
            'name.unique' => 'Страна с таким названием уже существует',
            'name.max' => 'Название не должно превышать 255 символов',
        ]);

        $country->update($validated);

        return redirect()
            ->route('admin.countries.index')
            ->with('success', 'Страна успешно обновлена');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        try {
            $country->delete();
            return redirect()
                ->route('admin.countries.index')
                ->with('success', 'Страна успешно удалена');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.countries.index')
                ->with('error', 'Ошибка при удалении страны. Возможно, она используется в фильмах.');
        }
    }
}
