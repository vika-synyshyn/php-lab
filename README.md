# Електронна система для туристичного оператора

Навчальний вебзастосунок для управління турами, напрямками, готелями, програмами подорожей, виїздами, бронюваннями, учасниками та платежами. Передбачено ролі туриста, менеджера та адміністратора.

## Технології

PHP 8.4.1+, Laravel 13, SQLite, Eloquent ORM, Blade, Sanctum, Swagger, Sentry, PHPUnit, Laravel Pint, GitHub Actions.

## Локальний запуск (PowerShell)

Потрібні PHP із розширеннями для Laravel та SQLite і Composer. Команди виконуються в корені репозиторію.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env; php artisan key:generate }
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate
php artisan l5-swagger:generate
php artisan serve
```

Для наповнення **нової порожньої** бази демонстраційними даними можна виконати `php artisan db:seed`.

- Вебінтерфейс: http://127.0.0.1:8000
- REST API: `/api/v1`
- Swagger: `/api/documentation`
- Перевірка працездатності: `/health`

## Архітектура

- `app/Http/Controllers/Web` та `app/Http/Controllers/Api/V1` — тонкі контролери.
- `app/Http/Requests` — валідація FormRequest.
- `app/Services` — спільна бізнес-логіка Web/API та транзакції.
- `app/DTO` — типізований об'єкт `TourData`.
- `app/Models`, `app/Policies`, `app/Http/Resources` — дані, авторизація та серіалізація.
- `app/Jobs` — завдання черги.
- `resources/views` — Blade-шаблони.
- `routes` — ресурсні маршрути та прив'язка моделей.
- `database` — міграції, фабрики та сідери.
- `tests/Unit`, `tests/Feature` — автоматизовані тести.

Детальніше: [архітектура та UML](docs/architecture.md).

## Черга та Sentry

Для асинхронного виконання встановіть у локальному `.env` `QUEUE_CONNECTION=database`. З `MAIL_MAILER=log` повідомлення записуються до журналу. В окремому терміналі запустіть `php artisan queue:work`. Завдання створення туру диспетчеризується після завершення транзакції.

Для моніторингу винятків можна задати власний `SENTRY_LARAVEL_DSN` у `.env`. Надсилання персональних даних за замовчуванням вимкнено (`SENTRY_SEND_DEFAULT_PII=false`). Не додавайте `.env` до Git. У тестах і CI DSN вимкнено.

## Контроль якості

```powershell
php vendor/bin/pint --test
php artisan test
php artisan l5-swagger:generate
php artisan route:cache
php artisan route:clear
```

Остання локальна перевірка: 64 успішні тести, 269 assertions; Pint перевірив 221 файл і виправив два порушення стилю. CI-пайплайн `.github/workflows/php-ci.yml` виконує встановлення залежностей, підготовку середовища, Pint, генерацію Swagger та PHPUnit при Pull Request до `main` або push у `main`.
