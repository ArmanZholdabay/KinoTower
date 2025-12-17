@extends('admin.layouts.app')

@section('title', 'Страны')
@section('page-title', 'Управление странами')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Список стран</h3>
        <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">
            ➕ Добавить страну
        </a>
    </div>

    @if($countries->isEmpty())
        <div style="padding: 40px; text-align: center; color: #999;">
            <p style="font-size: 18px; margin-bottom: 15px;">📭 Страны не найдены</p>
            <p>Начните с добавления первой страны</p>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Название</th>
                        <th style="width: 200px; text-align: center;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($countries as $country)
                        <tr>
                            <td>{{ $country->id }}</td>
                            <td>{{ $country->name }}</td>
                            <td style="text-align: center;">
                                <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-success btn-sm">
                                    ✏️ Изменить
                                </a>
                                <form action="{{ route('admin.countries.destroy', $country) }}" 
                                      method="POST" 
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Вы уверены, что хотите удалить эту страну?');">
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

        @if($countries->hasPages())
            <div style="padding: 20px; border-top: 1px solid #f5f7fa; background: #f9fafb;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div style="color: #666; font-size: 14px;">
                        Показано <strong>{{ $countries->firstItem() }}</strong> - <strong>{{ $countries->lastItem() }}</strong> из <strong>{{ $countries->total() }}</strong> стран
                    </div>
                    <div>
                        {{ $countries->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

@endsection

