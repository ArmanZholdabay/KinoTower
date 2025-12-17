@extends('admin.layouts.app')

@section('title', 'Добавить жанр к фильму')
@section('page-title', 'Добавление жанра к фильму')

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
            <a href="{{ route('admin.category-films.index', $film) }}" class="btn" style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white;">
                ⬅️ Назад к жанрам
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Добавить жанр к фильму</h3>
    </div>

    <form action="{{ route('admin.category-films.store', $film) }}" method="POST">
        @csrf

        <div style="padding: 25px;">
            <div class="form-group">
                <label for="category_id" class="form-label">
                    Выберите жанр <span style="color: #fa709a;">*</span>
                </label>
                <select name="category_id" 
                        id="category_id" 
                        class="form-control @error('category_id') is-invalid @enderror" 
                        required
                        autofocus>
                    <option value="">Выберите жанр</option>
                    @foreach($categories as $category)
                        @if($category->parent_id === null)
                            <optgroup label="{{ $category->name }}">
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @foreach($category->children as $child)
                                    <option value="{{ $child->id }}" 
                                            {{ old('category_id') == $child->id ? 'selected' : '' }}>
                                        &nbsp;&nbsp;&nbsp;↳ {{ $child->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @elseif($category->parent === null)
                            <option value="{{ $category->id }}" 
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small style="display: block; margin-top: 8px; color: #666; font-size: 13px;">
                    💡 Выберите жанр из списка доступных. Уже добавленные жанры не отображаются.
                </small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    ➕ Добавить жанр
                </button>
                <a href="{{ route('admin.category-films.index', $film) }}" class="btn btn-secondary">
                    ❌ Отмена
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Информация о текущих жанрах -->
@if($film->categories->isNotEmpty())
<div class="card" style="background: #f9fafb;">
    <div class="card-header">
        <h4 style="margin: 0; font-size: 16px;">Уже добавленные жанры:</h4>
    </div>
    <div style="padding: 20px;">
        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            @foreach($film->categories as $category)
                <span style="padding: 8px 15px; background: white; border: 2px solid #667eea; border-radius: 6px; font-size: 14px; color: #667eea; font-weight: 500;">
                    ✓ {{ $category->name }}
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
    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e1e8ed;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-control.is-invalid {
        border-color: #fa709a;
    }

    .invalid-feedback {
        display: block;
        margin-top: 8px;
        color: #fa709a;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        padding-top: 10px;
    }

    .btn-secondary {
        background: #e1e8ed;
        color: #333;
    }

    .btn-secondary:hover {
        background: #d1d8dd;
    }

    select.form-control {
        cursor: pointer;
    }

    optgroup {
        font-weight: bold;
        color: #333;
    }
</style>
@endpush
@endsection

