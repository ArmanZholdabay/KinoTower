@extends('admin.layouts.app')

@section('title', 'Жанры фильма: ' . $film->name)
@section('page-title', 'Управление жанрами фильма')

@section('content')
<div class="card" style="margin-bottom: 20px;">
    <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px 10px 0 0;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0 0 10px 0; font-size: 24px;">🎬 {{ $film->name }}</h3>
                <p style="margin: 0; opacity: 0.9;">
                    {{ $film->country->name ?? 'Не указана' }} | {{ $film->year_of_issue }} | {{ $film->duration }} мин. | {{ $film->age }}+
                </p>
            </div>
            <a href="{{ route('admin.films.index') }}" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white;">
                ⬅️ Назад к фильмам
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Жанры фильма</h3>
        @if($availableCategories->isNotEmpty())
            <a href="{{ route('admin.category-films.create', $film) }}" class="btn btn-primary">
                ➕ Добавить жанр
            </a>
        @endif
    </div>

    @if($film->categories->isEmpty())
        <div style="padding: 40px; text-align: center; color: #999;">
            <p style="font-size: 18px; margin-bottom: 15px;">📭 Жанры не добавлены</p>
            <p>Начните с добавления первого жанра к фильму</p>
            @if($availableCategories->isNotEmpty())
                <a href="{{ route('admin.category-films.create', $film) }}" class="btn btn-primary" style="margin-top: 15px;">
                    ➕ Добавить первый жанр
                </a>
            @else
                <p style="color: #fa709a; margin-top: 15px;">⚠️ Сначала создайте жанры в разделе "Категории"</p>
            @endif
        </div>
    @else
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Название жанра</th>
                        <th style="width: 150px;">Родительская категория</th>
                        <th style="width: 150px; text-align: center;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($film->categories as $category)
                        @php
                            $categoryFilm = \App\Models\CategoryFilm::where('film_id', $film->id)
                                ->where('category_id', $category->id)
                                ->first();
                        @endphp
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                            </td>
                            <td>
                                @if($category->parent)
                                    <span style="padding: 4px 10px; background: #f5f7fa; border-radius: 4px; font-size: 13px;">
                                        {{ $category->parent->name }}
                                    </span>
                                @else
                                    <span style="color: #999;">Основная категория</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if($categoryFilm)
                                    <form action="{{ route('admin.category-films.destroy', [$film, $categoryFilm]) }}" 
                                          method="POST" 
                                          style="display: inline-block;"
                                          onsubmit="return confirm('Вы уверены, что хотите удалить этот жанр у фильма?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            🗑️ Удалить
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($availableCategories->isEmpty())
            <div style="padding: 15px; background: #f9fafb; border-top: 1px solid #f5f7fa; text-align: center; color: #666;">
                ✅ Все доступные жанры добавлены к этому фильму
            </div>
        @endif
    @endif
</div>

@if($availableCategories->isNotEmpty())
    <div class="card" style="background: #f9fafb;">
        <div style="padding: 20px;">
            <h4 style="margin: 0 0 15px 0; font-size: 16px; color: #333;">💡 Доступные для добавления жанры:</h4>
            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                @foreach($availableCategories as $category)
                    <span style="padding: 8px 15px; background: white; border: 2px solid #e1e8ed; border-radius: 6px; font-size: 14px; color: #666;">
                        {{ $category->name }}
                        @if($category->parent)
                            <span style="font-size: 12px; opacity: 0.7;">({{ $category->parent->name }})</span>
                        @endif
                    </span>
                @endforeach
            </div>
        </div>
    </div>
@endif

@push('styles')
<style>
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
</style>
@endpush
@endsection

