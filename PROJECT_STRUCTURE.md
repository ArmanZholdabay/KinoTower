# 📁 Структура проекта KinoTower

## 🗂️ Основные директории

```
laravel12/
├── app/                          # Основной код приложения
│   ├── Http/
│   │   └── Controllers/
│   │       └── Admin/
│   │           ├── AuthController.php          # Аутентификация админов
│   │           └── DashboardController.php     # Главная страница админки
│   ├── Models/                   # Eloquent модели
│   │   ├── Admin.php            # Модель администратора
│   │   ├── Category.php         # Модель категории
│   │   ├── CategoryFilm.php     # Pivot модель
│   │   ├── Country.php          # Модель страны
│   │   ├── Film.php             # Модель фильма
│   │   ├── Gender.php           # Модель пола
│   │   ├── Rating.php           # Модель рейтинга
│   │   ├── Review.php           # Модель отзыва
│   │   └── User.php             # Модель пользователя
│   └── Providers/
│       ├── AppServiceProvider.php
│       └── RouteServiceProvider.php  # Роутинг для админки
│
├── bootstrap/                    # Загрузка фреймворка
│   ├── app.php                  # Конфигурация middleware
│   └── providers.php            # Регистрация провайдеров
│
├── config/                       # Конфигурационные файлы
│   ├── app.php
│   ├── auth.php                 # ⭐ Настройки guards и providers
│   ├── database.php
│   └── ...
│
├── database/                     # База данных
│   ├── factories/               # Фабрики для тестовых данных
│   │   ├── AdminFactory.php
│   │   ├── CategoryFactory.php
│   │   ├── CountryFactory.php
│   │   ├── GenderFactory.php
│   │   └── UserFactory.php
│   ├── migrations/              # Миграции БД
│   │   ├── 2025_12_07_222115_create_genders_table.php
│   │   ├── 2025_12_07_222117_create_categories_table.php
│   │   ├── 2025_12_07_222117_create_countries_table.php
│   │   ├── 2025_12_07_222118_create_films_table.php
│   │   ├── 2025_12_07_222118_create_users_table.php
│   │   ├── 2025_12_07_222119_create_category_films_table.php
│   │   ├── 2025_12_07_222120_create_reviews_table.php
│   │   ├── 2025_12_07_222121_create_admins_table.php
│   │   └── 2025_12_07_222121_create_ratings_table.php
│   ├── seeders/                 # Сиды для заполнения БД
│   │   ├── AdminSeeder.php      # ⭐ Создает админа по умолчанию
│   │   ├── CategorySeeder.php   # 10 жанров
│   │   ├── CountrySeeder.php    # 15 стран
│   │   ├── DatabaseSeeder.php   # Главный сид
│   │   └── GenderSeeder.php     # 2 пола
│   └── database_schema.sql      # SQL схема БД
│
├── public/                       # Публичная директория
│   ├── index.php                # Точка входа
│   └── ...
│
├── resources/                    # Ресурсы приложения
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/                   # Blade шаблоны
│       ├── admin/
│       │   ├── layouts/
│       │   │   └── app.blade.php        # ⭐ Layout админки
│       │   ├── auth/
│       │   │   └── login.blade.php      # ⭐ Страница входа
│       │   └── index.blade.php          # ⭐ Главная страница
│       └── welcome.blade.php
│
├── routes/                       # Маршруты
│   ├── admin.php                # ⭐ Маршруты админ-панели
│   ├── api.php                  # API маршруты
│   ├── console.php              # Консольные команды
│   └── web.php                  # Публичные маршруты
│
├── storage/                      # Хранилище
│   ├── app/                     # Файлы приложения
│   ├── framework/               # Кеш, сессии, views
│   └── logs/                    # Логи
│
├── tests/                        # Тесты
│   ├── Feature/
│   └── Unit/
│
├── vendor/                       # Composer зависимости
│
├── .env                         # ⚠️ Конфигурация окружения (создать вручную!)
├── composer.json                # Composer зависимости
├── package.json                 # NPM зависимости
├── vite.config.js              # Vite конфигурация
│
└── Документация/
    ├── README.md                # Общее описание
    ├── INSTALLATION.md          # Подробная установка
    ├── QUICKSTART.md            # Быстрый старт
    ├── CHECKLIST.md             # Чеклист заданий
    ├── REPORT.md                # Отчет о работе
    └── PROJECT_STRUCTURE.md     # Этот файл
```

---

## 🎯 Ключевые файлы (⭐)

### Аутентификация
- `config/auth.php` - guards и providers
- `app/Models/Admin.php` - модель админа
- `app/Http/Controllers/Admin/AuthController.php` - логика входа/выхода
- `resources/views/admin/auth/login.blade.php` - форма входа

### Админ-панель
- `routes/admin.php` - маршруты админки
- `app/Providers/RouteServiceProvider.php` - регистрация маршрутов
- `resources/views/admin/layouts/app.blade.php` - layout
- `resources/views/admin/index.blade.php` - главная страница
- `app/Http/Controllers/Admin/DashboardController.php` - контроллер главной

### База данных
- `database/migrations/` - все таблицы
- `database/seeders/AdminSeeder.php` - админ по умолчанию
- `database/seeders/DatabaseSeeder.php` - запуск всех сидов

---

## 🗄️ Схема базы данных

```
┌─────────────┐
│   genders   │
│─────────────│
│ id          │───┐
│ name        │   │
└─────────────┘   │
                  │
┌─────────────┐   │    ┌──────────────┐
│  countries  │   │    │    users     │
│─────────────│   │    │──────────────│
│ id          │───┼────│ id           │
│ name        │   │    │ fio          │
└─────────────┘   │    │ birthday     │
                  │    │ gender_id    │◄──┘
┌─────────────┐   │    │ email        │
│ categories  │   │    │ password     │
│─────────────│   │    │ created_at   │
│ id          │◄──┼─┐  │ updated_at   │
│ name        │   │ │  │ deleted_at   │
│ parent_id   │───┘ │  └──────────────┘
│ created_at  │     │         │
│ updated_at  │     │         │
│ deleted_at  │     │         │
└─────────────┘     │         │
       │            │         │
       │            │         │
       ▼            │         ▼
┌──────────────┐   │  ┌──────────────┐
│category_films│   │  │   reviews    │
│──────────────│   │  │──────────────│
│ id           │   │  │ id           │
│ category_id  │───┘  │ film_id      │◄─┐
│ film_id      │◄─┐   │ user_id      │  │
└──────────────┘  │   │ message      │  │
                  │   │ is_approved  │  │
                  │   │ created_at   │  │
┌──────────────┐  │   │ updated_at   │  │
│    films     │  │   │ deleted_at   │  │
│──────────────│  │   └──────────────┘  │
│ id           │──┤                     │
│ name         │  │   ┌──────────────┐  │
│ country_id   │◄─┘   │   ratings    │  │
│ duration     │      │──────────────│  │
│ year_of_issue│      │ id           │  │
│ age          │      │ film_id      │──┘
│ link_img     │      │ user_id      │
│ link_kinopoisk│     │ ball         │
│ link_video   │      │ created_at   │
│ created_at   │      │ updated_at   │
│ updated_at   │      └──────────────┘
│ deleted_at   │
└──────────────┘

┌──────────────┐
│    admins    │
│──────────────│
│ id           │
│ name         │
│ email        │
│ password     │
│ remember_token│
│ created_at   │
│ updated_at   │
└──────────────┘
```

---

## 🔗 Отношения моделей

### Film
- `belongsTo(Country)` - страна производства
- `belongsToMany(Category)` - жанры (многие-ко-многим)
- `hasMany(Review)` - отзывы
- `hasMany(Rating)` - рейтинги

### User
- `belongsTo(Gender)` - пол
- `hasMany(Review)` - отзывы пользователя
- `hasMany(Rating)` - рейтинги пользователя

### Category
- `belongsTo(Category)` - родительская категория
- `hasMany(Category)` - дочерние категории
- `belongsToMany(Film)` - фильмы (многие-ко-многим)

### Review
- `belongsTo(Film)` - фильм
- `belongsTo(User)` - автор

### Rating
- `belongsTo(Film)` - фильм
- `belongsTo(User)` - автор

### Country
- `hasMany(Film)` - фильмы этой страны

### Gender
- `hasMany(User)` - пользователи этого пола

---

## 🛣️ Маршруты

### Публичные (routes/web.php)
```
GET  /                  → welcome view
```

### API (routes/api.php)
```
GET  /api/user          → текущий пользователь (auth:sanctum)
```

### Админ-панель (routes/admin.php)
```
Гостевые:
GET  /admin/login       → admin.auth.login view
POST /admin/login       → AuthController@login

Защищенные (auth:admin):
GET  /admin             → DashboardController@index
POST /admin/logout      → AuthController@logout
```

---

## 🎨 Компоненты админ-панели

### Layout (admin/layouts/app.blade.php)
```
┌─────────────────────────────────────────┐
│              Header                     │
│  [Title]              [User] [Logout]   │
├──────────┬──────────────────────────────┤
│          │                              │
│ Sidebar  │      Main Content            │
│          │                              │
│ 📊 Главная│  ┌────────────────────┐    │
│ 🎥 Фильмы │  │  Stats Cards       │    │
│ 📁 Категории│ └────────────────────┘   │
│ 🌍 Страны │                             │
│ 👥 Пользователи│ ┌──────────────────┐  │
│ 💬 Отзывы │  │  Content Area      │    │
│ ⭐ Рейтинги│ └──────────────────────┘   │
│          │                              │
└──────────┴──────────────────────────────┘
```

### Главная страница (admin/index.blade.php)
- Статистические карточки (4 шт)
- Приветственный блок
- Быстрые действия
- Таблица последних отзывов

### Страница входа (admin/auth/login.blade.php)
- Форма с email и password
- Checkbox "Запомнить меня"
- Кнопка "Войти"
- Отображение ошибок

---

## 📦 Зависимости

### Composer (PHP)
- laravel/framework: ^12.0
- laravel/sanctum: ^4.0
- laravel/tinker: ^2.10.1

### NPM (JavaScript)
- vite: ^6.0.11
- tailwindcss: ^4.0.0
- axios: ^1.8.2
- laravel-vite-plugin: ^1.2.0

---

## 🔐 Безопасность

### Guards
- `web` - для обычных пользователей
- `admin` - для администраторов

### Middleware
- `admin` группа включает:
  - EncryptCookies
  - AddQueuedCookiesToResponse
  - StartSession
  - ShareErrorsFromSession
  - ValidateCsrfToken
  - SubstituteBindings

### Защита
- CSRF токены на всех формах
- Хеширование паролей (bcrypt)
- Session-based аутентификация
- Middleware защита маршрутов

---

## 📝 Документация

1. **README.md** - краткое описание проекта
2. **INSTALLATION.md** - подробная инструкция по установке
3. **QUICKSTART.md** - быстрый старт за 8 шагов
4. **CHECKLIST.md** - детальный чеклист выполненных заданий
5. **REPORT.md** - полный отчет о проделанной работе
6. **PROJECT_STRUCTURE.md** - этот файл

---

**Проект готов к использованию! 🚀**

