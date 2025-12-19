@extends('admin.layouts.app')

@section('title', 'Пользователи')
@section('page-title', 'Управление пользователями')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Список пользователей</h3>
    </div>

    <!-- Форма фильтрации -->
    <div style="padding: 20px; background: #f9fafb; border-bottom: 1px solid #f5f7fa;">
        <form action="{{ route('admin.users.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
            <div>
                <label for="search" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    🔍 Поиск по ФИО
                </label>
                <input type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Введите ФИО"
                    style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
            </div>

            <div>
                <label for="email" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    📧 Поиск по email
                </label>
                <input type="text"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ request('email') }}"
                    placeholder="Введите email"
                    style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
            </div>

            <div>
                <label for="show_deleted" style="display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #333;">
                    🗑️ Показать удаленных
                </label>
                <select name="show_deleted" id="show_deleted" class="form-control" style="padding: 10px; border: 2px solid #e1e8ed; border-radius: 6px; width: 100%;">
                    <option value="0" {{ request('show_deleted') != '1' ? 'selected' : '' }}>Активные пользователи</option>
                    <option value="1" {{ request('show_deleted') == '1' ? 'selected' : '' }}>Удаленные пользователи</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Применить
                </button>
                @if(request()->hasAny(['search', 'email', 'show_deleted']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="padding: 10px 15px;">
                    Сбросить
                </a>
                @endif
            </div>
        </form>
    </div>

    @if($users->isEmpty())
    <div style="padding: 40px; text-align: center; color: #999;">
        <p style="font-size: 18px; margin-bottom: 15px;">📭 Пользователи не найдены</p>
        <p>{{ request('show_deleted') == '1' ? 'Нет удаленных пользователей' : 'Нет активных пользователей' }}</p>
    </div>
    @else
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>ФИО</th>
                    <th style="width: 200px;">Email</th>
                    <th style="width: 120px;">Дата рождения</th>
                    <th style="width: 120px;">Пол</th>
                    <th style="width: 150px;">Дата регистрации</th>
                    <th style="width: 250px; text-align: center;">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="{{ $user->trashed() ? 'opacity: 0.6; background-color: #fee;' : '' }}">
                    <td>{{ $user->id }}</td>
                    <td>
                        <strong>{{ $user->fio }}</strong>
                        @if($user->trashed())
                        <span style="color: #d62839; font-size: 12px; margin-left: 8px;">(Удален)</span>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->birthday ? $user->birthday->format('d.m.Y') : 'Не указана' }}</td>
                    <td>{{ $user->gender->name ?? 'Не указан' }}</td>
                    <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
                    <td style="text-align: center;">
                        @if($user->trashed())
                        <form action="{{ route('admin.users.restore', $user->id) }}"
                            method="POST"
                            style="display: inline-block;">
                            @csrf
                            @method('POST')
                            <button type="submit" class="btn btn-success btn-sm">
                                ♻️ Восстановить
                            </button>
                        </form>
                        @else
                        <form action="{{ route('admin.users.destroy', $user) }}"
                            method="POST"
                            style="display: inline-block;"
                            onsubmit="return confirm('Вы уверены, что хотите удалить этого пользователя?');">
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

    @if($users->hasPages())
    <div style="padding: 20px; border-top: 1px solid #f5f7fa; background: #f9fafb;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div style="color: #666; font-size: 14px;">
                Показано <strong>{{ $users->firstItem() }}</strong> - <strong>{{ $users->lastItem() }}</strong> из <strong>{{ $users->total() }}</strong> пользователей
            </div>
            <div>
                {{ $users->appends(request()->query())->links('vendor.pagination.custom') }}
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

