# БЦ «Маяк-Плаза» — Система управления

Полнофункциональная CRM для бизнес-центра на **Laravel 13 + Vue 3 + Inertia.js + Tailwind CSS**.

## Модули

- **Авторизация** — регистрация и вход (Laravel Breeze)
- **Дашборд** — статистика, графики Chart.js, быстрые действия
- **Арендаторы** — CRUD, поиск, фильтры, карточка с историей договоров
- **Договоры** — создание, фильтры, просмотр PDF, кнопка «Забронировать помещение»
- **Бронирования** — календарь, таблица, предстоящие брони
- **Платежи** — история, оплата договора, отчёты по доходам
- **Помещения** — карточки, фильтры, редактирование

## Быстрый старт

```bash
cd mayak-plaza

# Установка зависимостей (если ещё не установлены)
composer install
npm install

# Настройка окружения
cp .env.example .env
php artisan key:generate

# База данных (SQLite по умолчанию)
php artisan migrate --seed

# Сборка фронтенда
npm run dev

# В другом терминале — сервер
php artisan serve
```

Откройте http://localhost:8000

### Тестовый аккаунт

- **Email:** admin@mayak-plaza.ru
- **Пароль:** password

## API Endpoints

Все API-роуты защищены `auth:sanctum` (сессионная авторизация):

| Метод | URL | Описание |
|-------|-----|----------|
| POST | `/api/register` | Регистрация |
| POST | `/api/login` | Вход |
| GET/POST/PUT/DELETE | `/api/tenants` | Арендаторы |
| GET/POST/PUT/DELETE | `/api/contracts` | Договоры |
| GET | `/api/contracts/{id}/pdf` | PDF договора |
| GET/POST/PUT/DELETE | `/api/bookings` | Бронирования |
| GET/POST/PUT/DELETE | `/api/payments` | Платежи |
| GET | `/api/payments/reports/summary` | Отчёты |
| GET/POST/PUT/DELETE | `/api/properties` | Помещения |
| GET | `/api/dashboard` | Данные дашборда |

## MySQL

В `.env` замените:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mayak_plaza
DB_USERNAME=root
DB_PASSWORD=your_password
```

Затем: `php artisan migrate --seed`

## Цветовая схема

| Цвет | HEX | Назначение |
|------|-----|------------|
| Голубой | `#00B4D8` | Основной акцент |
| Тёмный | `#0F172A` | Фон |
| Фиолетовый | `#7B3FE4` | Акценты |
| Светло-голубой | `#22D3EE` | Hover |
| Небесный | `#E0F2FE` | Подсветка |
| Индиго | `#4F46E5` | Кнопки |

## Структура

```
app/
├── Http/Controllers/
│   ├── Api/          # REST API контроллеры
│   └── *PageController.php  # Inertia страницы
├── Models/           # User, Tenant, Property, Contract, Booking, Payment
database/
├── migrations/
└── seeders/
resources/js/
├── Pages/            # Vue страницы по модулям
├── Components/       # UI компоненты
├── Layouts/          # AuthenticatedLayout, GuestLayout
├── stores/           # Pinia (toast)
└── composables/      # useApi
```
