# Task Management API

RESTful API для управления списком задач с аутентификацией по токену (Sanctum).

## Требования
- PHP 8.2+
- Docker (Docker Compose)

## Установка

1. Клонируйте репозиторий.
2. Установите зависимости (если нет локального PHP, можно через Docker):
   ```bash
   docker run --rm -v $(pwd):/var/www -w /var/www composer install
   ```
   *Примечание для Windows (PowerShell):*
   ```powershell
   docker run --rm -v ${PWD}:/var/www -w /var/www composer install
   ```
3. Скопируйте файл окружения:
   ```bash
   cp .env.example .env
   ```
4. Запустите Docker контейнеры:
   ```bash
   docker compose up -d --build
   ```
5. Сгенерируйте ключ приложения:
   ```bash
   docker compose exec app php artisan key:generate
   ```
6. Запустите миграции:
   ```bash
   docker compose exec app php artisan migrate
   ```

## API Эндпоинты

### Аутентификация
- `POST /api/login` - Вход. Тело: `{"email": "...", "password": "..."}`. Возвращает `{"token": "..."}`.
- `POST /api/logout` - Выход. Требует `Authorization: Bearer <token>`.

### Задачи (требуют авторизации)
- `GET /api/tasks` - Список задач пользователя (пагинированный).
- `GET /api/tasks/{id}` - Получение конкретной задачи.
- `POST /api/tasks` - Создание задачи.
- `PUT/PATCH /api/tasks/{id}` - Обновление задачи.
- `DELETE /api/tasks/{id}` - Удаление задачи.

## Команды
Проверка просроченных задач (запускается автоматически ежедневно или вручную):
```bash
docker compose exec app php artisan tasks:check-overdue
```

## Тестирование
```bash
docker compose exec app php artisan test
```

## Наполнение базы
```bash
docker compose exec app php artisan db:seed

Login: test@example.com / Password: password
```
