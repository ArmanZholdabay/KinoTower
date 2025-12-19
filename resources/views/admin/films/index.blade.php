@extends('admin.layouts.app')

@section('title', 'Фильмы')
@section('page-title', 'Управление фильмами')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Список фильмов</h3>
        <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
            ➕ Добавить фильм
        </a>
    </div>

    <!-- Форма фильтрации -->
    <div style="padding: 20px; background: #f9fafb; border-bottom: 1px solid #f5f7fa;">
        <form action="{{ route('admin.films.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
            <div>
                <label for="search" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    🔍 Поиск по названию
                </label>
                <input type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Введите название фильма"
                    style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
            </div>

            <div>
                <label for="country_id" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    🌍 Страна
                </label>
                <select name="country_id" id="country_id" class="form-control" style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
                    <option value="">Все страны</option>
                    @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                        {{ $country->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category_id" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    📁 Жанр
                </label>
                <select name="category_id" id="category_id" class="form-control" style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
                    <option value="">Все жанры</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @foreach($category->children as $child)
                    <option value="{{ $child->id }}" {{ request('category_id') == $child->id ? 'selected' : '' }}>
                        &nbsp;&nbsp;&nbsp;↳ {{ $child->name }}
                    </option>
                    @endforeach
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Применить
                </button>
                @if(request()->hasAny(['search', 'country_id', 'category_id']))
                <a href="{{ route('admin.films.index') }}" class="btn btn-secondary" style="padding: 10px 15px;">
                    Сбросить
                </a>
                @endif
            </div>
        </form>
    </div>

    @if($films->isEmpty())
    <div style="padding: 40px; text-align: center; color: #999;">
        <p style="font-size: 18px; margin-bottom: 15px;">📭 Фильмы не найдены</p>
        <p>Начните с добавления первого фильма</p>
    </div>
    @else
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th style="width: 100px;">Постер</th>
                    <th>Название</th>
                    <th style="width: 150px;">Страна</th>
                    <th style="width: 200px;">Жанры</th>
                    <th style="width: 80px;">Год</th>
                    <th style="width: 100px;">Длительность</th>
                    <th style="width: 60px;">Возраст</th>
                    <th style="width: 140px; text-align: center;">Рейтинг</th>
                    <th style="width: 250px; text-align: center;">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($films as $film)
                <tr>
                    <td>{{ $film->id }}</td>
                    <td>
                        @if($film->link_img)
                        <a href="{{ $film->link_img }}" target="_blank" title="Открыть в полном размере" style="display: block;">
                            <div style="width: 80px; height: 120px; border-radius: 6px; overflow: hidden; border: 2px solid #e1e8ed; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                                onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.2)';"
                                onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)';">
                                <img src="{{ $film->link_img }}"
                                    alt="{{ $film->name }}"
                                    style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                    onerror="this.style.display='none'; this.parentElement.querySelector('.error-placeholder').style.display='flex';">
                                <div class="error-placeholder" style="width: 100%; height: 100%; background: #f5f7fa; display: none; align-items: center; justify-content: center; font-size: 32px;">
                                    🎬
                                </div>
                            </div>
                        </a>
                        @else
                        <div style="width: 80px; height: 120px; background: #f5f7fa; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 32px; border: 2px solid #e1e8ed;">
                            🎬
                        </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $film->name }}</strong>
                    </td>
                    <td>{{ $film->country->name ?? 'Не указана' }}</td>
                    <td>
                        @if($film->categories->isNotEmpty())
                        @foreach($film->categories as $category)
                        <span style="display: inline-block; padding: 3px 8px; background: #e1e8ed; border-radius: 4px; font-size: 12px; margin: 2px;">
                            {{ $category->name }}
                        </span>
                        @endforeach
                        @else
                        <span style="color: #999;">Не указаны</span>
                        @endif
                    </td>
                    <td>{{ $film->year_of_issue }}</td>
                    <td>{{ $film->duration }} мин.</td>
                    <td>{{ $film->age }}+</td>
                    <td style="text-align: center;">
                        @php
                        $ratingsCount = $film->ratings->count();
                        $averageRating = $ratingsCount > 0
                        ? round($film->ratings->avg('ball'), 1)
                        : 0;
                        @endphp
                        @if($ratingsCount > 0)
                        <div class="rating-display">
                            <div class="rating-value">{{ number_format($averageRating, 1, '.', '') }}</div>
                            <div class="rating-count">{{ number_format($ratingsCount, 0, '.', ' ') }}</div>
                        </div>
                        @else
                        <div class="rating-display no-rating">
                            <div class="rating-value">—</div>
                            <div class="rating-count">Нет оценок</div>
                        </div>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <a href="{{ route('admin.category-films.index', $film) }}" class="btn btn-sm" style="background: #4facfe; color: white;">
                            📁 Жанры
                        </a>
                        <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-success btn-sm">
                            ✏️ Изменить
                        </a>
                        <form action="{{ route('admin.films.destroy', $film) }}"
                            method="POST"
                            style="display: inline-block;"
                            onsubmit="return confirm('Вы уверены, что хотите удалить этот фильм?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                🗑️ Удалить
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($films->hasPages())
    <div style="padding: 20px; border-top: 1px solid #f5f7fa; background: #f9fafb;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="color: #666; font-size: 14px;">
                Показано <strong>{{ $films->firstItem() }}</strong> - <strong>{{ $films->lastItem() }}</strong> из <strong>{{ $films->total() }}</strong> фильмов
            </div>
            <div>
                {{ $films->appends(request()->query())->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
    @endif
    @endif
</div>

@push('styles')
<style>
    /* Rating Display */
    .rating-display {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        min-width: 120px;
    }

    .rating-value {
        font-size: 24px;
        font-weight: 700;
        background: linear-gradient(135deg, #d4af37 0%, #f4c430 50%, #d4af37 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        color: #d4af37;
        line-height: 1.2;
        position: relative;
        display: inline-block;
        text-shadow: 0 2px 4px rgba(212, 175, 55, 0.3);
    }

    .rating-count {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
        font-weight: 500;
    }

    .rating-display.no-rating .rating-value {
        font-size: 20px;
        color: #cbd5e0;
        -webkit-text-fill-color: #cbd5e0;
        background: none;
    }

    .rating-display.no-rating .rating-value::before,
    .rating-display.no-rating .rating-value::after {
        display: none;
    }

    .rating-display.no-rating .rating-count {
        color: #94a3b8;
        font-size: 11px;
    }

    /* Pagination container */
    nav[role="navigation"] {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    /* Info text (Showing 1 to 15 of 20 results) */
    nav[role="navigation"] p {
        margin: 0;
        font-size: 14px;
        color: #64748b;
    }

    /* Filter button */
    .btn-secondary {
        background: linear-gradient(135deg, #cbd5e0 0%, #94a3b8 100%);
        color: #1e3a5f;
        border: none;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 4px 12px rgba(148, 163, 184, 0.3);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(148, 163, 184, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
        nav[role="navigation"] {
            flex-direction: column;
        }

        .pagination a,
        .pagination span {
            min-width: 35px;
            height: 35px;
            padding: 0 10px;
            font-size: 13px;
        }

        .rating-display {
            min-width: 100px;
            padding: 6px 8px;
        }

        .rating-value {
            font-size: 20px;
        }

    }
</style>
@endpush
@endsection