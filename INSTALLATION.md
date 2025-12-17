# 🎬 KinoTower - Инструкция по установке

## Описание проекта
KinoTower - это веб-приложение для управления онлайн-кинотеатром, разработанное на Laravel 12.

---

## ✅ Выполненные задания

### Задание 1: Установка Laravel ✓
- ✅ Фреймворк Laravel 12 установлен
- ✅ База данных `kinotower` создана
- ✅ Настроено подключение к БД (DB_HOST=mysql-8.2)
- ✅ Миграции по умолчанию выполнены

### Задание 2: Создание миграций ✓
Созданы все миграции в соответствии со схемой БД:
- ✅ `genders` - таблица полов
- ✅ `countries` - таблица стран
- ✅ `categories` - таблица категорий (с поддержкой иерархии)
- ✅ `users` - таблица пользователей
- ✅ `films` - таблица фильмов
- ✅ `category_films` - связь многие-ко-многим
- ✅ `reviews` - таблица отзывов
- ✅ `ratings` - таблица рейтингов
- ✅ `admins` - таблица администраторов

### Задание 3: Сиды и фабрики ✓
Созданы и работают:
- ✅ `GenderSeeder` - добавляет "Мужской" и "Женский"
- ✅ `CountrySeeder` - добавляет 15 стран
- ✅ `CategorySeeder` - добавляет 10 жанров
- ✅ `AdminSeeder` - создает админа по умолчанию
- ✅ Фабрики для всех справочных таблиц

### Задание 4: Модели и отношения ✓
Созданы все модели с правильными отношениями:

**Film:**
- ✅ belongsTo(Country)
- ✅ belongsToMany(Category)
- ✅ hasMany(Review)
- ✅ hasMany(Rating)
- ✅ SoftDeletes включен
- ✅ $fillable настроен

**User:**
- ✅ belongsTo(Gender)
- ✅ hasMany(Review)
- ✅ hasMany(Rating)
- ✅ SoftDeletes включен
- ✅ $fillable настроен

**Category:**
- ✅ belongsTo(Category) - parent
- ✅ hasMany(Category) - children
- ✅ belongsToMany(Film)
- ✅ SoftDeletes включен
- ✅ $fillable настроен

**Review:**
- ✅ belongsTo(Film)
- ✅ belongsTo(User)
- ✅ SoftDeletes включен
- ✅ $fillable настроен

**Rating:**
- ✅ belongsTo(Film)
- ✅ belongsTo(User)
- ✅ $fillable настроен

### Задание 5: Шаблоны ✓
- ✅ Создан красивый layout `admin/layouts/app.blade.php`
- ✅ Создана страница входа `admin/auth/login.blade.php`
- ✅ Создана главная страница админки `admin/index.blade.php`
- ✅ Современный дизайн с градиентами
- ✅ Адаптивная верстка
- ✅ Sidebar с навигацией
- ✅ Header с информацией о пользователе

### Задание 6: Аутентификация ✓
- ✅ Таблица `admins` создана через миграцию
- ✅ Модель `Admin` extends `Authenticatable`
- ✅ `AdminFactory` создана
- ✅ `AdminSeeder` добавляет админа (email: admin@kinotower.com, password: admin123)
- ✅ Guard `admin` настроен в `config/auth.php`
- ✅ Provider `admins` настроен
- ✅ `RouteServiceProvider` создан и зарегистрирован
- ✅ Файл `routes/admin.php` создан
- ✅ Middleware группа `admin` добавлена в `bootstrap/app.php`
- ✅ `AuthController` создан с методами:
  - `index()` - показывает форму входа
  - `login()` - обрабатывает вход
  - `logout()` - выход из системы
- ✅ Маршруты настроены:
  - `GET /admin/login` - форма входа
  - `POST /admin/login` - обработка входа
  - `POST /admin/logout` - выход
  - `GET /admin` - главная страница (защищена auth:admin)
- ✅ `DashboardController` создан для главной страницы

---

## 📋 Инструкция по запуску

### 1. Создайте файл .env
Скопируйте содержимое из `.env.example` или создайте новый файл `.env` со следующими настройками:

```env
APP_NAME=KinoTower
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql-8.2
DB_PORT=3306
DB_DATABASE=kinotower
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

### 2. Установите зависимости
```bash
composer install
npm install
```

### 3. Сгенерируйте ключ приложения
```bash
php artisan key:generate
```

### 4. Создайте базу данных
Создайте базу данных `kinotower` в MySQL:
```sql
CREATE DATABASE kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Выполните миграции
```bash
php artisan migrate
```

### 6. Запустите сиды
```bash
php artisan db:seed
```

Это создаст:
- 2 пола (Мужской, Женский)
- 15 стран
- 10 категорий фильмов
- Админа по умолчанию (admin@kinotower.com / admin123)

### 7. Скомпилируйте frontend
```bash
npm run dev
```

### 8. Запустите сервер
```bash
php artisan serve
```

---

## 🔐 Доступ к админ-панели

После установки вы можете войти в админ-панель:

**URL:** http://127.0.0.1:8000/admin/login

**Учетные данные по умолчанию:**
- Email: `admin@kinotower.com`
- Пароль: `admin123`

---

## 📁 Структура проекта

```
app/
├── Http/
│   └── Controllers/
│       └── Admin/
│           ├── AuthController.php      # Аутентификация админов
│           └── DashboardController.php # Главная страница
├── Models/
│   ├── Admin.php                       # Модель админа
│   ├── Category.php                    # Модель категории
│   ├── CategoryFilm.php                # Pivot модель
│   ├── Country.php                     # Модель страны
│   ├── Film.php                        # Модель фильма
│   ├── Gender.php                      # Модель пола
│   ├── Rating.php                      # Модель рейтинга
│   ├── Review.php                      # Модель отзыва
│   └── User.php                        # Модель пользователя
└── Providers/
    └── RouteServiceProvider.php        # Роутинг для админки

database/
├── factories/                          # Фабрики для тестовых данных
├── migrations/                         # Миграции БД
└── seeders/                           # Сиды для заполнения БД

resources/
└── views/
    └── admin/
        ├── layouts/
        │   └── app.blade.php          # Layout админки
        ├── auth/
        │   └── login.blade.php        # Страница входа
        └── index.blade.php            # Главная страница

routes/
├── admin.php                          # Маршруты админки
├── api.php                            # API маршруты
└── web.php                            # Публичные маршруты
```

---

## 🎨 Особенности реализации

### Дизайн
- Современный градиентный дизайн
- Адаптивная верстка (mobile-friendly)
- Sidebar с навигацией
- Статистические карточки на главной
- Красивая форма входа

### Безопасность
- Отдельный guard для админов
- CSRF защита
- Хеширование паролей
- Session-based аутентификация

### База данных
- Soft Deletes для основных таблиц
- Timestamps для отслеживания изменений
- Foreign keys с правильными constraints
- Иерархические категории (parent_id)
- Модерация отзывов (is_approved)

---

## 🚀 Следующие шаги

Для полноценной работы приложения необходимо реализовать:

1. **CRUD для фильмов**
   - Список фильмов
   - Добавление фильма
   - Редактирование фильма
   - Удаление фильма
   - Загрузка изображений

2. **CRUD для категорий**
   - Управление жанрами
   - Иерархия категорий

3. **Управление пользователями**
   - Просмотр списка
   - Блокировка/разблокировка

4. **Модерация отзывов**
   - Одобрение/отклонение
   - Удаление

5. **Публичная часть**
   - Каталог фильмов
   - Страница фильма
   - Регистрация пользователей
   - Добавление отзывов и рейтингов

---

## 📞 Поддержка

Если у вас возникли проблемы при установке:

1. Убедитесь, что версия PHP >= 8.2
2. Проверьте подключение к базе данных
3. Убедитесь, что все расширения PHP установлены
4. Проверьте права доступа к папкам `storage` и `bootstrap/cache`

```bash
chmod -R 775 storage bootstrap/cache
```

---

## ✨ Технологии

- **Backend:** Laravel 12.0
- **PHP:** 8.2+
- **Database:** MySQL 8.2
- **Frontend:** Blade Templates, Custom CSS
- **Authentication:** Laravel Guards
- **Testing:** Pest 3.7

---

**Проект готов к работе! 🎉**

