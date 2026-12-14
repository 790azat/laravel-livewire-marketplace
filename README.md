# Мини-Маркет — демо-маркетплейс на Laravel + Livewire

Простой пример маркетплейса: каталог товаров, поиск и фильтры без перезагрузки страницы, карточка товара и корзина. Всё интерактивное сделано на [Livewire](https://livewire.laravel.com), стили на Tailwind (CDN).

## Возможности

- **Каталог** с живым поиском, фильтром по категориям, сортировкой и фильтром «только со скидкой» (состояние фильтров сохраняется в URL).
- **Страница товара** с выбором количества и похожими товарами.
- **Корзина**: изменение количества, промокоды, оформление заказа с именем, телефоном и адресом.
- **Онлайн-чат** на всех страницах: бот сразу отвечает на частые вопросы (доставка, оплата, возврат, промокоды), оператор отвечает из админки или из Telegram.
- **Telegram**: в админке «Чаты» можно подключить своего бота (токен от @BotFather + /start). Сообщения посетителей приходят в Telegram, ответ через Reply уходит посетителю в чат (webhook `/telegram/webhook` с секретным заголовком).
- **Админ-панель** (`/admin`): обзор с выручкой и графиком, управление товарами (добавление, редактирование, скрытие, удаление), категориями и заказами (смена статуса).
- Счётчик корзины в шапке обновляется через Livewire-события.

## Как устроено

- `app/Support/Store` — хранилище JSON-документов (товары, категории, заказы). На Vercel это приватный Vercel Blob (`BLOB_READ_WRITE_TOKEN`), локально и в тестах — файлы в `storage/app/data`.
- `app/Support/Catalog.php` — каталог; пока админ ничего не менял, показываются демо-товары из кода.
- `app/Support/Orders.php`, `app/Support/Admin.php` — заказы и вход администратора.
- `app/Livewire/Admin/*` — страницы админ-панели; каждый Livewire-запрос проверяет вход (`AdminOnly`).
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

Локально вход в админку: `admin@example.com` / `password` (только в окружениях `local` и `testing`, если не задан `ADMIN_PASSWORD_HASH`).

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
ADMIN_EMAIL=...                # логин администратора
ADMIN_PASSWORD_HASH=...        # bcrypt-хэш пароля: php -r 'echo password_hash("пароль", PASSWORD_BCRYPT);'
BLOB_READ_WRITE_TOKEN=...      # появляется сам после подключения Blob-хранилища к проекту
```

Файловая система функции Vercel доступна только для чтения, поэтому все кэши Laravel пишутся в `/tmp`, а сессия хранится в cookie.
