# 🚀 Быстрый старт KinoTower

## Шаг 1: Создайте .env файл

Создайте файл `.env` в корне проекта со следующим содержимым:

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

## Шаг 2: Установите зависимости

```bash
composer install
npm install
```

## Шаг 3: Сгенерируйте ключ приложения

```bash
php artisan key:generate
```

## Шаг 4: Создайте базу данных

Откройте MySQL и выполните:

```sql
CREATE DATABASE kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Шаг 5: Выполните миграции

```bash
php artisan migrate
```

## Шаг 6: Заполните базу данных

```bash
php artisan db:seed
```

Это создаст:

-   2 пола (Мужской, Женский)
-   15 стран
-   10 категорий фильмов
-   Админа (admin@kinotower.com / admin123)

## Шаг 7: Запустите проект

В одном терминале:

```bash
php artisan serve
```

В другом терминале:

```bash
npm run dev
```

## Шаг 8: Откройте админ-панель

Откройте браузер и перейдите по адресу:

**http://127.0.0.1:8000/admin/login**

Войдите с учетными данными:

-   **Email:** admin@kinotower.com
-   **Пароль:** admin123

---

## ✅ Готово!

Теперь вы можете:

-   📊 Просматривать статистику на главной странице
-   🎥 Управлять фильмами (когда будет реализовано CRUD)
-   📁 Управлять категориями
-   👥 Просматривать пользователей
-   💬 Модерировать отзывы
-   ⭐ Отслеживать рейтинги

---

## 🔧 Полезные команды

```bash
# Очистка кеша
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Пересоздание БД
php artisan migrate:fresh --seed

# Просмотр маршрутов
php artisan route:list

# Запуск тестов
php artisan test
```

---

## ❓ Проблемы?

### Ошибка подключения к БД

-   Проверьте, что MySQL запущен
-   Проверьте настройки в `.env`
-   Убедитесь, что база данных создана

### Ошибка "No application encryption key"

```bash
php artisan key:generate
```

### Ошибки прав доступа

```bash
chmod -R 775 storage bootstrap/cache
```

### Не работает npm run dev

```bash
npm install
npm run build
```

---

**Приятной работы! 🎉**
