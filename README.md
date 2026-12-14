# Мини-Маркет — демо-маркетплейс на Laravel + Livewire

Простой пример маркетплейса: каталог товаров, поиск и фильтры без перезагрузки страницы, карточка товара и корзина. Всё интерактивное сделано на [Livewire](https://livewire.laravel.com), стили на Tailwind (CDN).

## Возможности

- **Каталог** с живым поиском, фильтром по категориям, сортировкой и фильтром «только со скидкой» (состояние фильтров сохраняется в URL).
- **Страница товара** с выбором количества и похожими товарами.
- **Корзина**: изменение количества, удаление, итоговая сумма, демо-оформление заказа.
- Счётчик корзины в шапке обновляется через Livewire-события.

## Как устроено

- `app/Support/Catalog.php` — демо-товары хранятся в коде, поэтому базе данных не нужна (удобно для serverless).
- `app/Support/Cart.php` — корзина в сессии (на Vercel сессия хранится в зашифрованной cookie).
- `app/Livewire/*` — компоненты `ProductCatalog`, `ProductShow`, `CartPage`, `CartCounter`.
- `api/index.php` + `vercel.json` — запуск на Vercel через community-runtime [`vercel-php`](https://github.com/vercel-community/php).

## Локальный запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Тесты: `php artisan test`.

## Деплой на Vercel

1. Импортируйте репозиторий в Vercel (Framework Preset: Other). Runtime `vercel-php` уже указан в `vercel.json`.
2. Добавьте переменные окружения проекта (Settings → Environment Variables):

```
APP_KEY=base64:...            # php artisan key:generate --show
APP_ENV=production
APP_DEBUG=false
APP_CONFIG_CACHE=/tmp/config.php
APP_EVENTS_CACHE=/tmp/events.php
APP_PACKAGES_CACHE=/tmp/packages.php
APP_ROUTES_CACHE=/tmp/routes.php
APP_SERVICES_CACHE=/tmp/services.php
VIEW_COMPILED_PATH=/tmp/views
CACHE_STORE=array
SESSION_DRIVER=cookie
LOG_CHANNEL=stderr
```

Файловая система функции Vercel доступна только для чтения, поэтому все кэши Laravel пишутся в `/tmp`, а сессия хранится в cookie.
