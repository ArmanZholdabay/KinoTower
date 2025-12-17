@extends('admin.layouts.app')

@section('title', $isEdit ? 'Редактировать фильм' : 'Добавить фильм')
@section('page-title', $isEdit ? 'Редактирование фильма' : 'Добавление фильма')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>{{ $isEdit ? 'Редактирование фильма' : 'Новый фильм' }}</h3>
    </div>

    <form action="{{ $isEdit ? route('admin.films.update', $film) : route('admin.films.store') }}"
        method="POST">
        @csrf
        @if($isEdit)
        @method('PUT')
        @endif

        <div style="padding: 25px;">
            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label for="name" class="form-label">
                        Название фильма <span style="color: #fa709a;">*</span>
                    </label>
                    <input type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $film->name) }}"
                        placeholder="Введите название фильма"
                        required
                        autofocus>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="country_id" class="form-label">
                        Страна <span style="color: #fa709a;">*</span>
                    </label>
                    <select name="country_id"
                        id="country_id"
                        class="form-control @error('country_id') is-invalid @enderror"
                        required>
                        <option value="">Выберите страну</option>
                        @foreach($countries as $country)
                        <option value="{{ $country->id }}"
                            {{ old('country_id', $film->country_id) == $country->id ? 'selected' : '' }}>
                            {{ $country->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('country_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="year_of_issue" class="form-label">
                        Год выпуска <span style="color: #fa709a;">*</span>
                    </label>
                    <input type="number"
                        name="year_of_issue"
                        id="year_of_issue"
                        class="form-control @error('year_of_issue') is-invalid @enderror"
                        value="{{ old('year_of_issue', $film->year_of_issue) }}"
                        min="1901"
                        max="2155"
                        placeholder="2024"
                        required>
                    @error('year_of_issue')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="duration" class="form-label">
                        Длительность (мин) <span style="color: #fa709a;">*</span>
                    </label>
                    <input type="number"
                        name="duration"
                        id="duration"
                        class="form-control @error('duration') is-invalid @enderror"
                        value="{{ old('duration', $film->duration) }}"
                        min="1"
                        placeholder="120"
                        required>
                    @error('duration')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="age" class="form-label">
                        Возрастное ограничение <span style="color: #fa709a;">*</span>
                    </label>
                    <select name="age"
                        id="age"
                        class="form-control @error('age') is-invalid @enderror"
                        required>
                        <option value="">Выберите возраст</option>
                        @foreach([0, 6, 12, 16, 18, 21] as $ageOption)
                        <option value="{{ $ageOption }}"
                            {{ old('age', $film->age) == $ageOption ? 'selected' : '' }}>
                            {{ $ageOption }}+
                        </option>
                        @endforeach
                    </select>
                    @error('age')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="categories" class="form-label">
                    Жанры
                </label>
                <div class="categories-grid">
                    @foreach($categories as $category)
                    <div class="category-section">
                        <label class="checkbox-label">
                            <input type="checkbox"
                                name="categories[]"
                                value="{{ $category->id }}"
                                {{ in_array($category->id, old('categories', $film->categories->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <span>{{ $category->name }}</span>
                        </label>
                        @if($category->children->isNotEmpty())
                        <div class="subcategories">
                            @foreach($category->children as $child)
                            <label class="checkbox-label">
                                <input type="checkbox"
                                    name="categories[]"
                                    value="{{ $child->id }}"
                                    {{ in_array($child->id, old('categories', $film->categories->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <span>{{ $child->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @error('categories')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="link_img" class="form-label">
                    Ссылка на изображение
                </label>
                <input type="url"
                    name="link_img"
                    id="link_img"
                    class="form-control @error('link_img') is-invalid @enderror"
                    value="{{ old('link_img', $film->link_img) }}"
                    placeholder="https://example.com/image.jpg"
                    onchange="updateImagePreview(this.value)">
                @error('link_img')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <!-- Превью изображения -->
                <div id="image-preview" style="margin-top: 15px;">
                    @if(old('link_img', $film->link_img))
                    <div style="display: flex; gap: 15px; align-items: flex-start; padding: 15px; background: #f9fafb; border-radius: 8px;">
                        <div style="width: 300px; height: 450px; border-radius: 8px; border: 2px solid #e1e8ed; overflow: hidden; background: #fff; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <img src="{{ old('link_img', $film->link_img) }}"
                                alt="Превью"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                onerror="this.style.display='none'; this.parentElement.querySelector('.error-placeholder').style.display='flex';">
                            <div class="error-placeholder" style="width: 100%; height: 100%; background: #f5f7fa; display: none; align-items: center; justify-content: center; flex-direction: column; gap: 10px;">
                                <div style="font-size: 64px;">🖼️</div>
                                <div style="font-size: 14px; color: #999; text-align: center; padding: 0 20px;">Не удалось загрузить изображение</div>
                            </div>
                        </div>
                        <div style="flex: 1; padding-top: 10px;">
                            <p style="margin: 0 0 10px 0; font-size: 14px; color: #333;">
                                <strong style="font-size: 16px;">✅ Превью постера</strong>
                            </p>
                            <p style="margin: 0 0 8px 0; font-size: 13px; color: #666; line-height: 1.6;">
                                📐 <strong>Размер:</strong> 300×450 пикселей<br>
                                🎨 <strong>Пропорции:</strong> 2:3 (стандарт постеров)<br>
                                💾 <strong>Формат:</strong> JPG, PNG, WebP
                            </p>
                            <div style="margin-top: 15px; padding: 12px; background: #e8f4fd; border-left: 3px solid #2196F3; border-radius: 4px;">
                                <p style="margin: 0; font-size: 12px; color: #1565C0; line-height: 1.5;">
                                    💡 <strong>Совет:</strong> Изображение автоматически масштабируется без искажений. Используйте качественные постеры для лучшего результата.
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label for="link_kinopoisk" class="form-label">
                    Ссылка на Кинопоиск
                </label>
                <input type="url"
                    name="link_kinopoisk"
                    id="link_kinopoisk"
                    class="form-control @error('link_kinopoisk') is-invalid @enderror"
                    value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}"
                    placeholder="https://www.kinopoisk.ru/film/...">
                @error('link_kinopoisk')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="link_video" class="form-label">
                    Ссылка на видео
                </label>
                <input type="url"
                    name="link_video"
                    id="link_video"
                    class="form-control @error('link_video') is-invalid @enderror"
                    value="{{ old('link_video', $film->link_video) }}"
                    placeholder="https://www.youtube.com/watch?v=...">
                @error('link_video')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    {{ $isEdit ? '💾 Сохранить изменения' : '➕ Добавить фильм' }}
                </button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">
                    ❌ Отмена
                </a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function updateImagePreview(url) {
        const previewContainer = document.getElementById('image-preview');

        if (!url) {
            previewContainer.innerHTML = '';
            return;
        }

        previewContainer.innerHTML = `
            <div style="display: flex; gap: 15px; align-items: flex-start; padding: 15px; background: #f9fafb; border-radius: 8px;">
                <div style="width: 300px; height: 450px; border-radius: 8px; border: 2px solid #e1e8ed; overflow: hidden; background: #fff; flex-shrink: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <img src="${url}" 
                         alt="Превью" 
                         style="width: 100%; height: 100%; object-fit: cover; display: block;"
                         onerror="this.style.display='none'; this.parentElement.querySelector('.error-placeholder').style.display='flex';">
                    <div class="error-placeholder" style="width: 100%; height: 100%; background: #f5f7fa; display: none; align-items: center; justify-content: center; flex-direction: column; gap: 10px;">
                        <div style="font-size: 64px;">🖼️</div>
                        <div style="font-size: 14px; color: #999; text-align: center; padding: 0 20px;">Не удалось загрузить изображение</div>
                    </div>
                </div>
                <div style="flex: 1; padding-top: 10px;">
                    <p style="margin: 0 0 10px 0; font-size: 14px; color: #333;">
                        <strong style="font-size: 16px;">✅ Превью постера</strong>
                    </p>
                    <p style="margin: 0 0 8px 0; font-size: 13px; color: #666; line-height: 1.6;">
                        📐 <strong>Размер:</strong> 300×450 пикселей<br>
                        🎨 <strong>Пропорции:</strong> 2:3 (стандарт постеров)<br>
                        💾 <strong>Формат:</strong> JPG, PNG, WebP
                    </p>
                    <div style="margin-top: 15px; padding: 12px; background: #e8f4fd; border-left: 3px solid #2196F3; border-radius: 4px;">
                        <p style="margin: 0; font-size: 12px; color: #1565C0; line-height: 1.5;">
                            💡 <strong>Совет:</strong> Изображение автоматически масштабируется без искажений. Используйте качественные постеры для лучшего результата.
                        </p>
                    </div>
                </div>
            </div>
        `;
    }
</script>
@endpush

@push('styles')
<style>
    .form-group {
        margin-bottom: 25px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 0;
    }

    .form-row .form-group {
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

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        padding: 20px;
        background: linear-gradient(135deg, rgba(224, 242, 254, 0.3) 0%, rgba(208, 232, 242, 0.3) 100%);
        border: 2px solid rgba(74, 144, 226, 0.2);
        border-radius: 16px;
        backdrop-filter: blur(10px);
    }

    .category-section {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .subcategories {
        padding-left: 20px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 14px;
        color: #1e3a5f;
        padding: 8px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .checkbox-label:hover {
        background: rgba(74, 144, 226, 0.1);
        transform: translateX(4px);
    }

    .checkbox-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #4a90e2;
    }

    .checkbox-label span {
        user-select: none;
    }
</style>
@endpush
@endsection