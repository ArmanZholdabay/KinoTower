@extends('admin.layouts.app')

@section('title', $isEdit ? 'Редактировать страну' : 'Добавить страну')
@section('page-title', $isEdit ? 'Редактирование страны' : 'Добавление страны')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>{{ $isEdit ? 'Редактирование страны' : 'Новая страна' }}</h3>
    </div>

    <form action="{{ $isEdit ? route('admin.countries.update', $country) : route('admin.countries.store') }}" 
          method="POST">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div style="padding: 25px;">
            <div class="form-group">
                <label for="name" class="form-label">
                    Название страны <span style="color: #fa709a;">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name', $country->name) }}"
                       placeholder="Введите название страны"
                       required
                       autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    {{ $isEdit ? '💾 Сохранить изменения' : '➕ Добавить страну' }}
                </button>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">
                    ❌ Отмена
                </a>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1e3a5f;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid rgba(74, 144, 226, 0.2);
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: inherit;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
    }

    .form-control:focus {
        outline: none;
        border-color: #4a90e2;
        box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.15);
        background: white;
    }

    .form-control.is-invalid {
        border-color: #d62839;
        box-shadow: 0 0 0 4px rgba(214, 40, 57, 0.15);
    }

    .invalid-feedback {
        display: block;
        margin-top: 8px;
        color: #d62839;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        padding-top: 10px;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #cbd5e0 0%, #94a3b8 100%);
        color: #1e3a5f;
        border-radius: 20px;
        box-shadow: 0 4px 12px rgba(148, 163, 184, 0.3);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(148, 163, 184, 0.4);
    }

    select.form-control {
        cursor: pointer;
    }
</style>
@endpush
@endsection

