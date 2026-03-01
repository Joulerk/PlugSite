# CodeAid Studio (MVP)

PHP-сайт сервиса помощи по программированию с RU/EN маршрутизацией, модалками, формами и SQLite.

## Запуск локально

1. Убедитесь, что установлен PHP 8.2+ с расширением SQLite.
2. В корне проекта выполните:
   ```bash
   php -S localhost:8000
   ```
3. Откройте:
   - `http://localhost:8000/ru`
   - `http://localhost:8000/en`

## Что реализовано

- Маршруты с глубиной до 4 уровней.
- RU/EN контент.
- Модалки, галереи и формы.
- Защита форм: CSRF + honeypot + rate limit.
- Хранение заявок в SQLite.
- MVP админка: `/ru/admin` и `/en/admin`.

## Переменные окружения

- `ADMIN_PASSWORD` — пароль входа в админку.
- `ADMIN_EMAIL` — email для получения уведомлений о новых заявках.

## Файлы

- `index.php` — основной роутер и рендер страниц.
- `public/assets/style.css` — стили.
- `public/assets/app.js` — JS модалок.
- `sitemap.php` — генерация sitemap.
