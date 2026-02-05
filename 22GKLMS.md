

## 0) Цель
Сделать веб-платформу для детского центра:
- Лиды + воронка (канбан)
- Группы (продукт/группа) и зачисления
- Карточка ребёнка (личное дело) — БЕЗ медраздела/медработника
- Посещаемость
- Финансы (начисления)
- Интеграции (Tilda webhook на лиды, Telegram login)
- Настройки
- Авторизация через Telegram (Login Widget) + подтверждение аккаунта админом перед доступом в CRM

MVP должен запускаться локально и быть готов к деплою на VPS.

---

## 1) Стек
- Laravel 11 (PHP 8.2+)
- Filament v3 (основной UI панели)
- MySQL 8
- Queue: database (MVP), позже Redis
- Файлы: local storage (MVP)
- Nginx + PHP-FPM для VPS

---

## 2) Домены и страницы
- `crm.globokids.ru` — Laravel CRM + Filament (единый домен для MVP)
- Основные роуты:
  - `/` -> редирект на `/login` или `/dashboard`
  - `/login` — страница логина через Telegram (кнопка)
  - `/auth/telegram/callback` — обработчик Telegram Login
  - `/pending-approval` — экран “ожидайте подтверждения”
  - `/dashboard` — главная CRM
  - `/admin` — Filament панель (это и есть CRM интерфейс)
  - `/404` кастомный Not Found (в идеале через стандарт Laravel)

---

## 3) Роли и доступы
### Роли (упрощённо для MVP)
- `admin` — всё
- `sales` — лиды, договоры, группы, дети, коммуникации (если будут)
- `teacher` — группы и посещаемость (только свои группы)
- `accountant` — финансы

**РОЛЬ `pediatrician` НЕ НУЖНА.**  
Медкарты/аллергии/препараты/прививки — НЕ делаем.

### Статусы пользователей
- `pending` — зарегистрирован через TG, но не подтверждён админом
- `active` — подтверждён, доступ в CRM
- `blocked` — заблокирован

---

## 4) Авторизация через Telegram (must-have)
Используем Telegram Login Widget. Кнопка может быть:
- либо на отдельной странице `/login` внутри Laravel (проще и стабильнее)
- либо на Tilda и редирект на callback Laravel (опционально)

### Поток:
1) Пользователь нажимает “Login with Telegram”
2) Telegram редиректит на:
   `GET /auth/telegram/callback?{telegram_params}`
3) Laravel проверяет подпись (hash validation) по Telegram docs
4) Upsert пользователя по `telegram_id`
5) Если пользователь новый — `status=pending` и роль по умолчанию `sales` (или `teacher` — не важно), редирект на `/pending-approval`
6) Если `status=active` — логин (session) и редирект в `/admin` или `/dashboard`

### Важные требования:
- Проверка подписи Telegram обязательна (HMAC SHA256).
- Проверка `auth_date` (не старее N секунд, например 1 день) — желательно.
- В `users` хранить `telegram_id` (unique) и поля `tg_username`, `tg_first_name`, `tg_last_name` (опционально).

### ENV переменные:
- `TELEGRAM_BOT_TOKEN=...`
- `TELEGRAM_BOT_USERNAME=...`
- `TELEGRAM_LOGIN_ALLOWED_DOMAIN=crm.globokids.ru`
- `APP_URL=https://crm.globokids.ru` (для локалки будет через туннель)

---

## 5) Модель данных (миграции + модели)

### organizations
- id
- name
- branding json nullable
- contacts json nullable
- settings json nullable
- timestamps

### users
- id
- organization_id (FK)
- role enum: `admin,sales,teacher,accountant`
- status enum: `pending,active,blocked`
- name nullable (можно собирать из tg)
- email nullable
- phone nullable
- telegram_id bigint unsigned unique
- tg_username nullable
- tg_first_name nullable
- tg_last_name nullable
- password nullable (не используем, но пусть будет nullable)
- timestamps

### products
- id, organization_id
- name
- description nullable
- base_price decimal(10,2) nullable
- is_active bool default true
- timestamps

### groups
- id, organization_id, product_id
- name
- capacity int
- teacher_user_id nullable
- monthly_price decimal(10,2) nullable
- status enum: `active,archived`
- schedule json nullable
- timestamps

### children (карточка ребёнка / личное дело)
- id, organization_id
- first_name
- last_name
- birthdate date nullable
- gender nullable
- parent_name nullable
- parent_phone nullable
- parent_email nullable
- address nullable
- emergency_contact_name nullable
- emergency_contact_phone nullable
- notes text nullable (важно: без медданных)
- status enum: `lead_child,enrolled,paused,left`
- timestamps

### enrollments (зачисление в группу)
- id, organization_id
- child_id FK
- group_id FK
- start_date date
- end_date date nullable
- status enum: `active,paused,left`
- timestamps
- unique(child_id, group_id, start_date)

### leads
- id, organization_id
- status enum: `new,contact,excursion,meeting,contract,won,lost`
- parent_name nullable
- phone nullable
- email nullable
- child_id nullable (если лид привязан к ребёнку)
- desired_product_id nullable
- desired_group_id nullable
- assignee_user_id nullable
- refusal_reason_id nullable
- last_activity_at datetime nullable
- next_task_at datetime nullable
- source nullable
- utm_source/utm_medium/utm_campaign/utm_content/utm_term nullable
- notes text nullable
- timestamps
- индексы по status, assignee_user_id, last_activity_at

### lead_activities
- id
- lead_id FK
- user_id FK
- type enum: `call,message,note,visit,meeting,contract,payment`
- payload json (комментарий/результат)
- created_at

### refusal_reasons
- id, organization_id
- name
- is_active bool default true

### attendance_records
- id, organization_id
- child_id FK
- group_id FK
- date date
- status enum: `present,absent,sick,vacation`
- comment nullable
- timestamps
- unique(child_id, group_id, date)

### billing_periods
- id, organization_id
- month string (YYYY-MM)
- status enum: `draft,finalized`
- timestamps
- unique(organization_id, month)

### monthly_charges
- id, organization_id
- billing_period_id FK
- child_id FK
- group_id FK
- base_amount decimal
- adjustments decimal default 0
- final_amount decimal
- calc_meta json nullable
- exported_at datetime nullable
- timestamps
- unique(billing_period_id, child_id, group_id)

### payments (опционально для MVP)
- id, organization_id
- child_id nullable, lead_id nullable
- amount decimal
- currency string default 'RUB'
- status enum: `pending,paid,failed,refunded`
- paid_at datetime nullable
- meta json nullable
- timestamps

### integrations
- id, organization_id
- type enum: `tilda,telegram,email,whatsapp`
- status enum: `disabled,enabled,error`
- config json
- last_checked_at datetime nullable
- last_error text nullable
- timestamps

---

## 6) Функционал по разделам (MVP)

### 6.1 Дашборд
- Лиды по стадиям (счётчики)
- Группы: заполненность (занято/вместимость)
- Доход (если payments есть) или начисления (monthly_charges)
- Последние действия (lead_activities)

### 6.2 Лиды — канбан
Колонки:
- new → contact → excursion → meeting → contract
Плюс вкладки: won, lost

Обязательное:
- создание/редактирование лида
- карточка лида с историей (activities)
- при переводе в `contact` — обязательный выбор продукта (desired_product_id)
- возможность создать ребёнка из лида и зачислить в группу (создать child + enrollment)
- напоминания через `next_task_at`
- экспорт лидов (CSV)

Drag&drop желателен, но если сложно — сделать изменение статуса через action.

### 6.3 Трафик
- отчёт по UTM: utm_source/utm_medium/utm_campaign
- фильтр по периоду
- количество лидов + конверсия в won
- свободные места по группам (на этом же экране)

### 6.4 Группы
- список групп с заполненностью
- карточка группы: вместимость, педагог, цена, список детей (active enrollments)
- смена статуса ученика: active/paused/left

### 6.5 Карточка ребёнка (личное дело)
- основная информация + контакты родителей
- история зачислений
- история посещаемости (за период)
- история начислений (за период)
- заметки (без мединфо)

### 6.6 Посещаемость
- экран: выбор группы + месяц
- таблица “дети × даты”
- статусы: present/absent/sick/vacation

### 6.7 Финансы
- выбор месяца (billing_period)
- список начислений по ученикам (monthly_charges)
- расчёт:
  - MVP rule: final_amount = monthly_price группы (или base_price продукта)
  - позже: учитывать sick/vacation через настройки
- экспорт начислений CSV/XLSX (на MVP достаточно CSV)

### 6.8 Интеграции
- страница интеграций с конфигом и статусом
- Tilda webhook:
  - `POST /api/webhooks/tilda/lead`
  - создаёт lead со статусом `new`, пишет utm и source=tilda

### 6.9 Настройки
- организация (name, contacts)
- правила расчёта (settings.billing_rules json)
- продукты (иерархия продуктов — базовый список products)
- права доступа (на MVP можно только назначение роли user.role)

---

## 7) Filament UI реализация
Сделать один Filament Panel как “CRM панель” на `/admin`.

- Навигация:
  - DashboardPage
  - Leads (custom page kanban) + LeadResource
  - GroupsResource
  - ChildrenResource
  - AttendancePage (custom)
  - FinancePage (custom) + resources billing_periods/monthly_charges
  - TrafficPage (custom)
  - IntegrationsResource
  - SettingsPage (custom)
  - UsersResource (только admin)

### Ограничение доступа по ролям:
- admin: всё
- sales: leads, children, groups (read), traffic (read)
- teacher: groups (только свои), attendance
- accountant: finance

Реализовать через Policies и/или Filament `canAccessPanel()` + query scoping.

---

## 8) Pending approval (обязательно)
Если user.status != active:
- доступ к `/admin` запрещён
- редирект на `/pending-approval`

Админ может активировать пользователя в UsersResource:
- action “Approve” -> status=active

---

## 9) Локальное тестирование Telegram login
Telegram/VK требуют публичный HTTPS URL для нормальной проверки и callback.
Для локалки использовать туннель:
- `ngrok http 8000` или `cloudflared tunnel --url http://localhost:8000`
- APP_URL поставить на https URL туннеля
- в BotFather настроить домен (/setdomain) под этот URL (или под staging домен)

---

## 10) Definition of Done (MVP)
- Telegram login работает: создаёт пользователя pending → редирект pending-approval
- Админ активирует пользователя → пользователь заходит в CRM
- Канбан лидов работает (создание/редактирование/смена статуса)
- При переводе в contact требует продукт
- Из лида можно создать ребёнка и зачислить в группу
- Группы показывают заполненность и детей
- Посещаемость отмечается по дням
- Финансы считают начисления за месяц и дают экспорт
- Tilda webhook создаёт лид с UTM

---

## 11) Порядок разработки
1) Миграции/модели/связи + seed organization
2) Filament panel + роли + UsersResource + approval flow
3) Telegram auth callback + hash validation + login + pending approval
4) Products/Groups/Children/Enrollments ресурсы
5) Leads: resource + activities + kanban page
6) Attendance page
7) Finance pages + charges
8) Traffic page
9) Integrations + Tilda webhook
10) Dashboard + README (deploy)

