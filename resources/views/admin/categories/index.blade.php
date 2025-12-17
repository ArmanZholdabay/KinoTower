@extends('admin.layouts.app')

@section('title', 'Категории')
@section('page-title', 'Управление категориями')

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Список категорий</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            ➕ Добавить категорию
        </a>
    </div>

    @if($categories->isEmpty())
        <div style="padding: 40px; text-align: center; color: #999;">
            <p style="font-size: 18px; margin-bottom: 15px;">📭 Категории не найдены</p>
            <p>Начните с добавления первой категории</p>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Название</th>
                        <th style="width: 250px;">Родительская категория</th>
                        <th style="width: 200px; text-align: center;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                {{ $category->name }}
                                @if($category->parent_id)
                                    <span style="font-size: 12px; color: #999; margin-left: 8px;">
                                        (подкатегория)
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($category->parent)
                                    <span style="padding: 4px 10px; background: #e1e8ed; border-radius: 4px; font-size: 13px;">
                                        {{ $category->parent->name }}
                                    </span>
                                @else
                                    <span style="color: #999; font-size: 13px;">—</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-success btn-sm">
                                    ✏️ Изменить
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" 
                                      method="POST" 
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Вы уверены, что хотите удалить эту категорию?');">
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

        @if($categories->hasPages())
            <div style="padding: 20px; border-top: 1px solid #f5f7fa; background: #f9fafb;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div style="color: #666; font-size: 14px;">
                        Показано <strong>{{ $categories->firstItem() }}</strong> - <strong>{{ $categories->lastItem() }}</strong> из <strong>{{ $categories->total() }}</strong> категорий
                    </div>
                    <div>
                        {{ $categories->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

@endsection

