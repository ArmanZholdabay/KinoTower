@extends('admin.layouts.app')

@section('title', 'Главная')
@section('page-title', 'Панель управления')

@section('content')
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon purple">
                🎥
            </div>
            <div class="stat-info">
                <h4>{{ $filmsCount ?? 0 }}</h4>
                <p>Всего фильмов</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                👥
            </div>
            <div class="stat-info">
                <h4>{{ $usersCount ?? 0 }}</h4>
                <p>Пользователей</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                💬
            </div>
            <div class="stat-info">
                <h4>{{ $reviewsCount ?? 0 }}</h4>
                <p>Отзывов</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                📁
            </div>
            <div class="stat-info">
                <h4>{{ $categoriesCount ?? 0 }}</h4>
                <p>Категорий</p>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
        <div class="card-header">
            <h3>Добро пожаловать в админ-панель KinoTower!</h3>
        </div>
        <p style="color: #666; line-height: 1.6;">
            Здесь вы можете управлять всем контентом вашего онлайн-кинотеатра:
        </p>
        <ul style="margin-top: 15px; margin-left: 20px; color: #666; line-height: 1.8;">
            <li>📽️ Добавлять и редактировать фильмы</li>
            <li>📂 Управлять категориями и жанрами</li>
            <li>👤 Просматривать пользователей</li>
            <li>✍️ Модерировать отзывы</li>
            <li>⭐ Отслеживать рейтинги</li>
        </ul>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3>Быстрые действия</h3>
        </div>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="{{ url('/admin/films/create') }}" class="btn btn-primary">
                ➕ Добавить фильм
            </a>
            <a href="{{ url('/admin/categories/create') }}" class="btn btn-success">
                ➕ Добавить категорию
            </a>
            <a href="{{ url('/admin/reviews') }}" class="btn btn-primary">
                📝 Проверить отзывы
            </a>
        </div>
    </div>

    @if(isset($recentReviews) && count($recentReviews) > 0)
    <!-- Recent Reviews -->
    <div class="card">
        <div class="card-header">
            <h3>Последние отзывы</h3>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Отзыв</th>
                    <th>Статус</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentReviews as $review)
                <tr>
                    <td>{{ $review->film->name ?? 'N/A' }}</td>
                    <td>{{ $review->user->fio ?? 'N/A' }}</td>
                    <td>{{ Str::limit($review->message, 50) }}</td>
                    <td>
                        @if($review->is_approved)
                            <span style="color: #43e97b;">✓ Одобрен</span>
                        @else
                            <span style="color: #fa709a;">⏳ На модерации</span>
                        @endif
                    </td>
                    <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
@endsection

