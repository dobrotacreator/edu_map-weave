# Interactive Map App (PHP + MySQL)

Минимальный каркас приложения для интерактивных карт на чистом PHP.

## Запуск в dev

1. Скопировать `.env.example` в `.env` и при необходимости поправить порты/пароли.
2. Собрать и поднять контейнеры:
   ```bash
   docker compose up --build
   ```
3. Приложение будет доступно на `http://localhost:${APP_PORT:-8080}`.

## Структура

- `public/` — фронт-контроллер `index.php`, статика (`assets/`).
- `src/` — код приложения (Controller, Service, Repository, Model, Core).
- `config/` — конфигурация (MySQL).
- `docs/adr/` — архитектурные решения.
- `scripts/init_db.sql` — схема БД для автозапуска в MySQL-контейнере.

## TODO

- Реализовать авторизацию и CRUD для точек.
- Подключить Leaflet и API для маркеров.
- Добавить тестовые данные (seed).

## Быстрые ссылки

- Карта: `/?r=map/index`
- Список точек: `/?r=place/index`
- Добавить точку: `/?r=place/create`
- Вход: `/?r=auth/login`
- Регистрация: `/?r=auth/register`
