@extends('admin.layouts.app')

@section('title', 'Отзывы')
@section('page-title', 'Управление отзывами к фильмам')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Список отзывов</h3>
    </div>

    <!-- Форма фильтрации -->
    <div style="padding: 20px; background: #f9fafb; border-bottom: 1px solid #f5f7fa;">
        <form action="{{ route('admin.reviews.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
            <div>
                <label for="film_id" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    🎥 Фильм
                </label>
                <select name="film_id" id="film_id" class="form-control" style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
                    <option value="">Все фильмы</option>
                    @foreach($films as $film)
                    <option value="{{ $film->id }}" {{ request('film_id') == $film->id ? 'selected' : '' }}>
                        {{ $film->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="is_approved" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    ✅ Статус одобрения
                </label>
                <select name="is_approved" id="is_approved" class="form-control" style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
                    <option value="">Все отзывы</option>
                    <option value="1" {{ request('is_approved') == '1' ? 'selected' : '' }}>Одобренные</option>
                    <option value="0" {{ request('is_approved') == '0' ? 'selected' : '' }}>Не одобренные</option>
                </select>
            </div>

            <div>
                <label for="search" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    🔍 Поиск по тексту
                </label>
                <input type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Введите текст отзыва"
                    style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Применить
                </button>
                @if(request()->hasAny(['film_id', 'is_approved', 'search']))
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary" style="padding: 10px 15px;">
                    Сбросить
                </a>
                @endif
            </div>
        </form>
    </div>

    @if($reviews->isEmpty())
    <div style="padding: 40px; text-align: center; color: #999;">
        <p style="font-size: 18px; margin-bottom: 15px;">📭 Отзывы не найдены</p>
        <p>Попробуйте изменить параметры фильтрации</p>
    </div>
    @else
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Отзыв</th>
                    <th style="width: 120px;">Статус</th>
                    <th style="width: 150px;">Дата создания</th>
                    <th style="width: 300px; text-align: center;">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td>
                        <strong>{{ $review->film->name ?? 'Фильм удален' }}</strong>
                    </td>
                    <td>
                        {{ $review->user->fio ?? 'Пользователь удален' }}<br>
                        <small style="color: #999;">{{ $review->user->email ?? '' }}</small>
                    </td>
                    <td>
                        <div style="max-width: 400px; max-height: 100px; overflow: auto;">
                            {{ Str::limit($review->message, 200) }}
                        </div>
                    </td>
                    <td>
                        @if($review->is_approved)
                        <span style="display: inline-block; padding: 4px 10px; background: #10b981; color: white; border-radius: 12px; font-size: 12px; font-weight: 600;">
                            ✅ Одобрен
                        </span>
                        @else
                        <span style="display: inline-block; padding: 4px 10px; background: #f59e0b; color: white; border-radius: 12px; font-size: 12px; font-weight: 600;">
                            ⏳ На модерации
                        </span>
                        @endif
                    </td>
                    <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                    <td style="text-align: center;">
                        @if(!$review->is_approved)
                        <form action="{{ route('admin.reviews.approve', $review) }}"
                            method="POST"
                            style="display: inline-block;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">
                                ✅ Одобрить
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('admin.reviews.destroy', $review) }}"
                            method="POST"
                            style="display: inline-block;"
                            onsubmit="return confirm('Вы уверены, что хотите удалить этот отзыв?');">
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

    @if($reviews->hasPages())
    <div style="padding: 20px; border-top: 1px solid #f5f7fa; background: #f9fafb;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="color: #666; font-size: 14px;">
                Показано <strong>{{ $reviews->firstItem() }}</strong> - <strong>{{ $reviews->lastItem() }}</strong> из <strong>{{ $reviews->total() }}</strong> отзывов
            </div>
            <div>
                {{ $reviews->appends(request()->query())->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
    @endif
    @endif
</div>

@push('styles')
<style>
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
</style>
@endpush
@endsection

