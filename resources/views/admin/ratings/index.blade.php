@extends('admin.layouts.app')

@section('title', 'Рейтинги')
@section('page-title', 'Управление рейтингами к фильмам')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Список оценок</h3>
    </div>

    <!-- Форма фильтрации -->
    <div style="padding: 20px; background: #f9fafb; border-bottom: 1px solid #f5f7fa;">
        <form action="{{ route('admin.ratings.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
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
                <label for="ball" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    ⭐ Оценка
                </label>
                <select name="ball" id="ball" class="form-control" style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
                    <option value="">Все оценки</option>
                    @for($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}" {{ request('ball') == $i ? 'selected' : '' }}>
                        {{ $i }} {{ $i == 1 ? 'балл' : ($i < 5 ? 'балла' : 'баллов') }}
                    </option>
                    @endfor
                </select>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Применить
                </button>
                @if(request()->hasAny(['film_id', 'ball']))
                <a href="{{ route('admin.ratings.index') }}" class="btn btn-secondary" style="padding: 10px 15px;">
                    Сбросить
                </a>
                @endif
            </div>
        </form>
    </div>

    @if($ratings->isEmpty())
    <div style="padding: 40px; text-align: center; color: #999;">
        <p style="font-size: 18px; margin-bottom: 15px;">📭 Оценки не найдены</p>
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
                    <th style="width: 120px; text-align: center;">Оценка</th>
                    <th style="width: 150px;">Дата создания</th>
                    <th style="width: 200px; text-align: center;">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ratings as $rating)
                <tr>
                    <td>{{ $rating->id }}</td>
                    <td>
                        <strong>{{ $rating->film->name ?? 'Фильм удален' }}</strong>
                    </td>
                    <td>
                        {{ $rating->user->fio ?? 'Пользователь удален' }}<br>
                        <small style="color: #999;">{{ $rating->user->email ?? '' }}</small>
                    </td>
                    <td style="text-align: center;">
                        <span style="display: inline-block; padding: 6px 12px; background: linear-gradient(135deg, #f4c430 0%, #e5a712 100%); color: #1e3a5f; border-radius: 12px; font-size: 16px; font-weight: 700; box-shadow: 0 2px 8px rgba(244, 196, 48, 0.3);">
                            ⭐ {{ $rating->ball }}
                        </span>
                    </td>
                    <td>{{ $rating->created_at->format('d.m.Y H:i') }}</td>
                    <td style="text-align: center;">
                        <form action="{{ route('admin.ratings.destroy', $rating) }}"
                            method="POST"
                            style="display: inline-block;"
                            onsubmit="return confirm('Вы уверены, что хотите удалить эту оценку?');">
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

    @if($ratings->hasPages())
    <div style="padding: 20px; border-top: 1px solid #f5f7fa; background: #f9fafb;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="color: #666; font-size: 14px;">
                Показано <strong>{{ $ratings->firstItem() }}</strong> - <strong>{{ $ratings->lastItem() }}</strong> из <strong>{{ $ratings->total() }}</strong> оценок
            </div>
            <div>
                {{ $ratings->appends(request()->query())->links('vendor.pagination.custom') }}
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

