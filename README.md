# Siem Reap All In One API

Professional Laravel 12 JSON API for Siem Reap places, categories, events, itineraries, reviews, and admin content management.

## Requirements

- PHP 8.2+
- Composer
- SQLite, MySQL, or PostgreSQL

## Local Setup

```bash
cd /Users/ronvireak/Documents/siemreap-all-in-one-api
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8001
```

The API will run at:

```text
http://127.0.0.1:8001/api/v1
```

Seeded accounts:

```text
Admin:    admin@siemreap.local / password
Traveler: traveler@example.com / password
```

## Postman

Import this collection:

```text
docs/postman/siem-reap-all-in-one-api.postman_collection.json
```

Suggested quick flow:

1. Run `Health`.
2. Run `Auth / Login Admin`; it automatically saves `{{token}}`.
3. Run public requests such as `Places / List Places`.
4. Run protected requests such as `Admin / Create Category` or `Reviews / Approve Review`.

Use this header for protected requests:

```text
Authorization: Bearer {{token}}
Accept: application/json
```

## Main Endpoints

```text
GET    /api/v1/health
POST   /api/v1/auth/register
POST   /api/v1/auth/login
GET    /api/v1/auth/me
POST   /api/v1/auth/logout

GET    /api/v1/categories
GET    /api/v1/places
GET    /api/v1/places/{slug}
GET    /api/v1/events
GET    /api/v1/itineraries
GET    /api/v1/reviews
POST   /api/v1/places/{slug}/reviews

POST   /api/v1/admin/categories
POST   /api/v1/admin/places
POST   /api/v1/admin/events
POST   /api/v1/admin/itineraries
PATCH  /api/v1/admin/reviews/{id}
```

## Useful Commands

```bash
php artisan route:list --path=api
php artisan test
./vendor/bin/pint
```
