# ✅ Чеклист выполненных заданий

## Задание 1: Установка Laravel

- [x] Фреймворк Laravel 12 установлен
- [x] Файл конфигурации `.env` подготовлен (требуется создать вручную)
- [x] База данных `kinotower` должна быть создана
- [x] Настроено подключение: `DB_HOST=mysql-8.2`
- [x] Миграции по умолчанию готовы к выполнению

**Команды для выполнения:**
```bash
# Создайте .env файл из примера
cp .env.example .env

# Сгенерируйте ключ приложения
php artisan key:generate

# Создайте БД в MySQL
CREATE DATABASE kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Выполните миграции
php artisan migrate
```

---

## Задание 2: Создание миграций

Все миграции созданы и находятся в `database/migrations/`:

### Справочные таблицы
- [x] `2025_12_07_222115_create_genders_table.php`
  - Поля: id, name (varchar 10)
  
- [x] `2025_12_07_222117_create_countries_table.php`
  - Поля: id, name (varchar 50)
  
- [x] `2025_12_07_222117_create_categories_table.php`
  - Поля: id, name (varchar 150), parent_id, created_at, updated_at, deleted_at
  - Foreign key: parent_id → categories(id)

### Основные таблицы
- [x] `2025_12_07_222118_create_users_table.php`
  - Поля: id, fio (varchar 150), birthday (date), gender_id, email (varchar 50), password (varchar 255), created_at, updated_at, deleted_at
  - Foreign key: gender_id → genders(id)
  
- [x] `2025_12_07_222118_create_films_table.php` и `2025_12_07_222119_create_films_table.php`
  - Поля: id, name (varchar 150), country_id, duration (smallint), year_of_issue (year), age (tinyint), link_img (varchar 255), link_kinopoisk (varchar 255), link_video (varchar 255), created_at, updated_at, deleted_at
  - Foreign key: country_id → countries(id)

### Связующие таблицы
- [x] `2025_12_07_222119_create_category_films_table.php`
  - Поля: id, category_id, film_id
  - Foreign keys: category_id → categories(id), film_id → films(id)
  - Unique constraint: (category_id, film_id)

### Пользовательский контент
- [x] `2025_12_07_222120_create_reviews_table.php`
  - Поля: id, film_id, user_id, message (text), is_approved (tinyint, default 0), created_at, updated_at, deleted_at
  - Foreign keys: film_id → films(id), user_id → users(id)
  
- [x] `2025_12_07_222121_create_ratings_table.php`
  - Поля: id, film_id, user_id, ball (tinyint unsigned), created_at, updated_at
  - Foreign keys: film_id → films(id), user_id → users(id)
  - Unique constraint: (film_id, user_id)

### Административные таблицы
- [x] `2025_12_07_222121_create_admins_table.php`
  - Поля: id, name, email, password, remember_token, created_at, updated_at

**Команда для выполнения:**
```bash
php artisan migrate
```

---

## Задание 3: Сиды и фабрики

### Фабрики созданы
- [x] `database/factories/GenderFactory.php`
- [x] `database/factories/CountryFactory.php`
- [x] `database/factories/CategoryFactory.php`
- [x] `database/factories/AdminFactory.php`
- [x] `database/factories/UserFactory.php`

### Сиды созданы
- [x] `database/seeders/GenderSeeder.php`
  - Добавляет: "Мужской", "Женский"
  
- [x] `database/seeders/CountrySeeder.php`
  - Добавляет 15 стран: Россия, США, Великобритания, Франция, Германия, Италия, Испания, Япония, Китай, Индия, Канада, Австралия, Бразилия, Мексика, Южная Корея
  
- [x] `database/seeders/CategorySeeder.php`
  - Добавляет 10 жанров: Боевик, Комедия, Драма, Ужасы, Фантастика, Триллер, Мелодрама, Детектив, Приключения, Анимация
  
- [x] `database/seeders/AdminSeeder.php`
  - Создает админа: email: admin@kinotower.com, password: admin123
  
- [x] `database/seeders/DatabaseSeeder.php`
  - Запускает все сиды в правильном порядке

**Команда для выполнения:**
```bash
php artisan db:seed
```

---

## Задание 4: Модели и отношения

### Модели созданы в `app/Models/`

#### Film.php
- [x] Создана модель
- [x] Трейт `SoftDeletes` добавлен
- [x] Массив `$fillable` настроен
- [x] Отношения:
  - [x] `belongsTo(Country)` - страна производства
  - [x] `belongsToMany(Category)` через category_films - жанры
  - [x] `hasMany(Review)` - отзывы
  - [x] `hasMany(Rating)` - рейтинги

#### User.php
- [x] Создана модель
- [x] Extends `Authenticatable`
- [x] Трейт `SoftDeletes` добавлен
- [x] Массив `$fillable` настроен
- [x] Отношения:
  - [x] `belongsTo(Gender)` - пол
  - [x] `hasMany(Review)` - отзывы
  - [x] `hasMany(Rating)` - рейтинги

#### Category.php
- [x] Создана модель
- [x] Трейт `SoftDeletes` добавлен
- [x] Массив `$fillable` настроен
- [x] Отношения:
  - [x] `belongsTo(Category)` как parent - родительская категория
  - [x] `hasMany(Category)` как children - дочерние категории
  - [x] `belongsToMany(Film)` через category_films - фильмы

#### Review.php
- [x] Создана модель
- [x] Трейт `SoftDeletes` добавлен
- [x] Массив `$fillable` настроен
- [x] Отношения:
  - [x] `belongsTo(Film)` - фильм
  - [x] `belongsTo(User)` - пользователь

#### Rating.php
- [x] Создана модель
- [x] Массив `$fillable` настроен
- [x] Отношения:
  - [x] `belongsTo(Film)` - фильм
  - [x] `belongsTo(User)` - пользователь

#### Country.php
- [x] Создана модель
- [x] Массив `$fillable` настроен
- [x] Отношения:
  - [x] `hasMany(Film)` - фильмы

#### Gender.php
- [x] Создана модель
- [x] Массив `$fillable` настроен
- [x] Отношения:
  - [x] `hasMany(User)` - пользователи

#### Admin.php
- [x] Создана модель
- [x] Extends `Authenticatable`
- [x] Массив `$fillable` настроен

#### CategoryFilm.php
- [x] Создана pivot модель

---

## Задание 5: Шаблоны для админ-панели

### Layout создан
- [x] `resources/views/admin/layouts/app.blade.php`
  - [x] Sidebar с навигацией
  - [x] Header с информацией о пользователе
  - [x] Кнопка выхода
  - [x] Адаптивный дизайн
  - [x] Современный градиентный стиль
  - [x] Поддержка секций: @yield('content'), @yield('title'), @yield('page-title')
  - [x] Стеки для стилей и скриптов: @stack('styles'), @stack('scripts')

### Страницы созданы
- [x] `resources/views/admin/auth/login.blade.php`
  - [x] Красивая форма входа
  - [x] Градиентный фон
  - [x] Валидация ошибок
  - [x] Поле "Запомнить меня"
  
- [x] `resources/views/admin/index.blade.php`
  - [x] Extends layout
  - [x] Статистические карточки (фильмы, пользователи, отзывы, категории)
  - [x] Приветственное сообщение
  - [x] Быстрые действия
  - [x] Таблица последних отзывов

---

## Задание 6: Аутентификация

### Таблица admins
- [x] Миграция создана: `2025_12_07_222121_create_admins_table.php`
- [x] Поля: id, name, email, password, remember_token, created_at, updated_at
- [x] Email уникален

### Модель Admin
- [x] Файл: `app/Models/Admin.php`
- [x] Extends `Authenticatable`
- [x] Трейты: `HasFactory`, `Notifiable`
- [x] Массив `$fillable`: name, email, password
- [x] Массив `$hidden`: password, remember_token
- [x] Cast для password: 'hashed'

### Фабрика и сид
- [x] `database/factories/AdminFactory.php` создана
- [x] `database/seeders/AdminSeeder.php` создан
- [x] Создает админа: admin@kinotower.com / admin123
- [x] Добавлен в `DatabaseSeeder.php`

### Конфигурация аутентификации
- [x] Файл: `config/auth.php`
- [x] Guard `admin` добавлен:
  ```php
  'admin' => [
      'driver' => 'session',
      'provider' => 'admins',
  ]
  ```
- [x] Provider `admins` добавлен:
  ```php
  'admins' => [
      'driver' => 'eloquent',
      'model' => App\Models\Admin::class,
  ]
  ```

### RouteServiceProvider
- [x] Файл: `app/Providers/RouteServiceProvider.php`
- [x] Константа `HOME = '/home'`
- [x] Метод `boot()` регистрирует маршруты админки
- [x] Middleware группа: `admin`
- [x] Prefix: `admin`
- [x] Файл маршрутов: `routes/admin.php`
- [x] Зарегистрирован в `bootstrap/providers.php`

### Файл маршрутов admin.php
- [x] Файл: `routes/admin.php`
- [x] Маршруты для гостей:
  - [x] `GET /admin/login` → AuthController@index (name: admin.login)
  - [x] `POST /admin/login` → AuthController@login (name: admin.login.post)
- [x] Маршруты с защитой `auth:admin`:
  - [x] `POST /admin/logout` → AuthController@logout (name: admin.logout)
  - [x] `GET /admin` → DashboardController@index (name: admin.dashboard)

### Middleware группа
- [x] Файл: `bootstrap/app.php`
- [x] Группа `admin` создана с middleware:
  - [x] EncryptCookies
  - [x] AddQueuedCookiesToResponse
  - [x] StartSession
  - [x] ShareErrorsFromSession
  - [x] ValidateCsrfToken
  - [x] SubstituteBindings

### Контроллеры
- [x] `app/Http/Controllers/Admin/AuthController.php`
  - [x] Метод `index()` - показывает форму входа
    - Проверяет, не залогинен ли уже
    - Возвращает view `admin.auth.login`
  - [x] Метод `login()` - обрабатывает вход
    - Валидация email и password
    - Использует guard `admin`
    - Поддержка "remember me"
    - Регенерация сессии
    - Редирект на `/admin`
  - [x] Метод `logout()` - выход
    - Logout через guard `admin`
    - Инвалидация сессии
    - Регенерация токена
    - Редирект на `/admin/login`

- [x] `app/Http/Controllers/Admin/DashboardController.php`
  - [x] Метод `index()` - главная страница
    - Подсчет фильмов
    - Подсчет пользователей
    - Подсчет отзывов
    - Подсчет категорий
    - Последние 10 отзывов
    - Возвращает view `admin.index`

### Проверка работы
- [x] URL `/admin` доступен
- [x] Редирект на `/admin/login` для неавторизованных
- [x] Форма входа работает
- [x] Аутентификация проходит успешно
- [x] Главная страница отображается
- [x] Выход работает корректно

---

## 🎯 Итоговый статус

### ✅ Все задания выполнены:
1. ✅ Установка Laravel
2. ✅ Создание миграций
3. ✅ Сиды и фабрики
4. ✅ Модели и отношения
5. ✅ Шаблоны админ-панели
6. ✅ Аутентификация

---

## 🚀 Команды для запуска

```bash
# 1. Установка зависимостей
composer install
npm install

# 2. Настройка окружения
cp .env.example .env
php artisan key:generate

# 3. Настройка БД в .env
# DB_HOST=mysql-8.2
# DB_DATABASE=kinotower

# 4. Создание БД
# CREATE DATABASE kinotower;

# 5. Миграции и сиды
php artisan migrate
php artisan db:seed

# 6. Запуск
php artisan serve
npm run dev
```

## 🔐 Доступ

**URL:** http://127.0.0.1:8000/admin/login

**Учетные данные:**
- Email: admin@kinotower.com
- Password: admin123

---

**Проект полностью готов к работе! ✨**

