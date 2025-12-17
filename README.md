# 🎬 KinoTower - Админ-панель онлайн-кинотеатра

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.0-red?style=for-the-badge&logo=laravel" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue?style=for-the-badge&logo=php" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/MySQL-8.2-orange?style=for-the-badge&logo=mysql" alt="MySQL 8.2">
</p>

## 📖 О проекте

**KinoTower** - это современная админ-панель для управления онлайн-кинотеатром, разработанная на Laravel 12. Проект включает полный функционал для управления фильмами, категориями, пользователями, отзывами и рейтингами.

### ✨ Основные возможности

- 🎥 **Управление фильмами** - добавление, редактирование, удаление
- 📁 **Категории** - иерархическая структура жанров
- 🌍 **Страны** - справочник стран производства
- 👥 **Пользователи** - управление пользователями системы
- 💬 **Отзывы** - модерация отзывов с системой одобрения
- ⭐ **Рейтинги** - система оценок фильмов
- 🔐 **Безопасность** - отдельная аутентификация для администраторов

## 🚀 Быстрый старт

### Требования

- PHP >= 8.2
- MySQL >= 8.0
- Composer
- Node.js & NPM

### Установка

1. **Клонируйте репозиторий**
```bash
git clone <repository-url>
cd laravel12
```

2. **Установите зависимости**
```bash
composer install
npm install
```

3. **Настройте окружение**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Настройте базу данных в .env**
```env
DB_CONNECTION=mysql
DB_HOST=mysql-8.2
DB_PORT=3306
DB_DATABASE=kinotower
DB_USERNAME=root
DB_PASSWORD=
```

5. **Создайте базу данных**
```sql
CREATE DATABASE kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

6. **Выполните миграции и сиды**
```bash
php artisan migrate
php artisan db:seed
```

7. **Запустите сервер**
```bash
php artisan serve
npm run dev
```

## 🔑 Доступ к админ-панели

После установки откройте браузер и перейдите по адресу:

**URL:** http://127.0.0.1:8000/admin/login

**Учетные данные:**
- Email: `admin@kinotower.com`
- Пароль: `admin123`

## 📊 Структура базы данных

### Основные таблицы

- **genders** - пола пользователей
- **countries** - страны производства фильмов
- **categories** - жанры фильмов (с поддержкой иерархии)
- **users** - пользователи системы
- **admins** - администраторы
- **films** - фильмы
- **category_films** - связь фильмов и категорий (многие-ко-многим)
- **reviews** - отзывы пользователей
- **ratings** - рейтинги фильмов

### Особенности

- ✅ Soft Deletes для основных таблиц
- ✅ Timestamps для отслеживания изменений
- ✅ Foreign Keys с правильными constraints
- ✅ Модерация отзывов (поле is_approved)
- ✅ Иерархические категории (parent_id)

## 🎨 Технологии

### Backend
- **Laravel 12.0** - PHP фреймворк
- **MySQL 8.2** - база данных
- **Laravel Sanctum** - API аутентификация
- **Pest** - тестирование

### Frontend
- **Blade Templates** - шаблонизатор
- **Vite 6.0** - сборщик
- **Tailwind CSS 4.0** - стилизация
- **Custom CSS** - кастомные стили для админки

## 📁 Структура проекта

```
app/
├── Http/Controllers/Admin/
│   ├── AuthController.php       # Аутентификация
│   └── DashboardController.php  # Главная страница
├── Models/                      # Eloquent модели
└── Providers/                   # Service providers

database/
├── factories/                   # Фабрики для тестов
├── migrations/                  # Миграции БД
└── seeders/                    # Сиды для заполнения

resources/views/admin/
├── layouts/app.blade.php       # Layout админки
├── auth/login.blade.php        # Страница входа
└── index.blade.php             # Главная страница

routes/
├── admin.php                   # Маршруты админки
├── api.php                     # API маршруты
└── web.php                     # Публичные маршруты
```

## 📝 Выполненные задания

Все 6 заданий из технического задания выполнены:

- ✅ **Задание 1:** Установка Laravel и настройка БД
- ✅ **Задание 2:** Создание миграций для всех таблиц
- ✅ **Задание 3:** Сиды и фабрики для справочников
- ✅ **Задание 4:** Модели с отношениями и SoftDeletes
- ✅ **Задание 5:** Шаблоны для админ-панели
- ✅ **Задание 6:** Аутентификация администраторов

Подробная информация в файле [INSTALLATION.md](INSTALLATION.md)

## 🔧 Полезные команды

```bash
# Запуск миграций
php artisan migrate

# Откат миграций
php artisan migrate:rollback

# Запуск сидов
php artisan db:seed

# Очистка кеша
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Запуск тестов
php artisan test

# Форматирование кода
./vendor/bin/pint
```

## 🎯 Следующие шаги

Для полноценной работы приложения рекомендуется реализовать:

1. CRUD операции для фильмов
2. CRUD операции для категорий
3. Управление пользователями
4. Модерация отзывов
5. Публичная часть сайта
6. API endpoints
7. Загрузка изображений
8. Поиск и фильтрация

## 📄 Лицензия

Проект разработан на базе Laravel Framework, который распространяется под лицензией [MIT license](https://opensource.org/licenses/MIT).

---

<p align="center">Разработано с ❤️ на Laravel 12</p>
