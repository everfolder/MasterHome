<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>


<project-style-rules>
# Правила стиля кода для проекта МастерДом

1. **Минимально необходимый код:** Пиши максимально простой, начального уровня, рабочий код без лишнего переусложнения и надуманных проверок.
2. **Контроллеры:**
   - Простая и прямолинейная логика: например, `$user = new User()`, присваивание полей, `$user->save()`, `return redirect()->...`.
   - Методы страниц в `PageController` просто возвращают шаблон (`return view('...')`).
   - Все действия с данными выносить в соответствующие контроллеры (`UserController`, `OrderController`, `ServiceController` и т.д.).
3. **Пароли:** Используется `md5($request->password)` при регистрации и проверке входа.
4. **Маршруты (`routes/web.php`):**
   - Всегда ссылаться на класс и метод контроллера: `Route::get('/...', [Controller::class, 'method'])->name('...')`.
   - Не использовать замыкания (`function () { ... }`) в `web.php`.
   - Имена для входа/регистрации: маршрут `registration` -> метод `register`, страница `auth` -> метод `login`.
5. **Шаблоны (`resources/views`):**
   - Bootstrap 5 (подключён локально в `layout.app`).
   - Простые проверки в Blade: `@auth`, `@endauth`, `auth()->user()->role == ...`.
   - Структура папок:
     - `layout/` — `app`, `navbar`, `footer`
     - `pages/` — обычные страницы и рубрики (`home`, `services`, `executors`, `how`, `contacts`, `auth`, `registration`, `cabinet`)
     - `admin/` — страницы администратора
- 
Пиши минимально необходимый код, уровня новичка, без лишних абстракций.
Не ставь лишние пустые строки, код компактный.
Раскладывай файлы по своим папкам и называй их понятно.
Работай в уже существующих контроллерах, новые не создавай.
Маршруты подключай только через методы контроллеров.
В моделях сразу прописывай связи, если они есть в базе.
</project-style-rules>


<project-architecture-and-files>
# Подробное описание реализации проекта (для переноса / повторения)

## Стек и ключевые решения
- **Фреймворк:** Laravel, **UI:** локальный Bootstrap 5.3.3 (`public/bootstrap-5.3.3-dist/`), пагинация через `Paginator::useBootstrapFive()` в `app/Providers/AppServiceProvider.php`.
- **Уровень кода:** максимально простой и понятный (уровень новичка). Вместо сложных вложенных `with()` и `whereHas()` используются прямые запросы, `pluck('id')` + `whereIn(...)`, прямое присваивание полей (`$model = new Model(); $model->field = ...; $model->save();`).
- **Аутентификация:** пароли хешируются и проверяются через `md5($request->password)`. Роли в таблице `users`: `0` — заказчик, `1` — исполнитель, `2` — администратор (`masterdom` / `masterdom`). Поле `is_blocked` ограничивает вход и действия.
- **Маршруты:** в `routes/web.php` нет замыканий — каждый маршрут ссылается на `[Controller::class, 'method']`.

## Структура шаблонов (`resources/views/`)
- `layout/app.blade.php` — общий HTML-каркас, подключение локального Bootstrap 5.3.3, базовые классы `.btn-brand`, `.text-brand`, `.hero-box`, `.hero-circle`, подключение `navbar` и `footer`.
- `layout/navbar.blade.php` — адаптивный Bootstrap-навбар: логотип с иконкой, 5 рубрик (`Главная`, `Услуги`, `Исполнители`, `Как это работает`, `Контакты`), для гостя — кнопки `Войти` и `Регистрация`, для авторизованного — кнопка `Админ-панель` (при `role == 2`), кликабельный блок с инициалами и ФИО (ссылка в `cabinet`), кнопка `Выйти`.
- `layout/footer.blade.php` — тёмный подвал (`#152822`) с логотипом, кратким описанием и ссылками.
- `pages/`:
  - `home.blade.php` — hero-блок с формой поиска в один ряд (запрос, категория, город, кнопка `Найти мастера →`), популярные категории (4 шт.), популярные исполнители (3 шт.), открытые заявки (3 шт.), блок с 3 шагами.
  - `services.blade.php` — левый сайдбар фильтров (поиск, категория, подкатегория, город, цена от/до) и список предложений исполнителей с пагинацией.
  - `executors.blade.php` — левый сайдбар фильтров (поиск, категория, город) и список одобренных исполнителей с пагинацией.
  - `executor_show.blade.php` — публичная карточка мастера (шапка с рейтингом и статистикой, «Обо мне», «Услуги и стоимость», «Портфолио», «Отзывы»).
  - `how.blade.php` — пошаговые карточки сценариев для Заказчика (7 шагов), Исполнителя (7 шагов) и Завершения заказа (4 шага).
  - `contacts.blade.php` — адрес, телефон, email, карта OpenStreetMap и форма обратной связи.
  - `auth.blade.php` — форма входа (`login`, `password`).
  - `registration.blade.php` — форма регистрации (`fio`, `login`, `phone`, `email`, `role`, `password`, `password_repeat`, `rules` + скрываемый JS-блок для исполнителя).
  - `cabinet.blade.php` — личный кабинет: проверка `is_blocked`; для `role == 1` — статус модерации, форма профиля с загрузкой фото и добавление/удаление своих услуг; для `role == 0` и `2` — карточка данных пользователя.
- `admin/`:
  - `nav.blade.php` — вкладки админки и вывод flash-сообщений (`success`, `error`, `$errors`).
  - `index.blade.php` — счётчики платформы и последние обращения с формы контактов.
  - `categories.blade.php` — добавление, переключение активности и безопасное удаление (с деактивацией при наличии связей) категорий и подкатегорий.
  - `services.blade.php` — управление общим справочником видов услуг.
  - `users.blade.php` — модерация профилей исполнителей (`approved`, `rejected` с причиной, `blocked`) и блокировка/разблокировка пользователей.

## Контроллеры (`app/Http/Controllers/`)
- `PageController` — `home`, `how`, `contacts`, `auth`, `registration`, `cabinet`, `admin`.
- `UserController` — `register`, `login`, `logout`, `adminIndex`, `toggleBlock`.
- `CategoryController` — `adminIndex`, `store`, `toggle`, `destroy`.
- `SubcategoryController` — `store`, `toggle`, `destroy`.
- `ServiceController` — `index` (публичный каталог с фильтрами), `adminIndex`, `store`, `toggle`, `destroy`.
- `ExecutorProfileController` — `index`, `show`, `moderate`, `saveProfile`.
- `ExecutorServiceController` — `store`, `destroy`.
- `ContactMessageController` — `store`.

## Модели и связи (`app/Models/`)
- `User`: `executorProfile`, `executorServices`, `customerOrders`, `executorOrders`, `reviewsReceived`, `reviewsGiven`.
- `Category`: `subcategories`, `orders`, `executorProfiles`.
- `Subcategory`: `category`, `services`, `orders`.
- `Service`: `subcategory`, `executorServices`.
- `ExecutorProfile`: `user`, `category`, `portfolioImages`.
- `ExecutorService`: `user`, `service`.
- `Order`: `customer`, `executor`, `category`, `subcategory`.
- `Reviews`: `order`, `executor`, `customer`.
</project-architecture-and-files>

<clone-variation-guidelines>
# Рекомендации по отличиям при создании второго похожего проекта
Если этот файл используется как основа для нового проекта с тем же ТЗ, вноси следующие незначительные отличия, чтобы проекты не были одинаковыми:
1. **Визуал и сетка:**
   - Смени акцентный цвет с зелёного `#108a65` на другой (например, глубокий синий `#2563eb`, индиго `#4f46e5` или графитовый с янтарным `#d97706`) и цвет футера.
   - В каталогах (`services`, `executors`) вынеси фильтры горизонтальной панелью над списком вместо левого сайдбара, либо выводи карточки сеткой `col-md-6` / `col-lg-4` вместо горизонтальных строк.
   - Измени расположение элементов в `home.blade.php` (например, поменяй местами блоки преимуществ и заявок, сделай другой стиль hero-блока).
2. **Структура кода и маршруты:**
   - Вынеси проверки авторизации и роли админа в собственные `middleware` вместо `if (!auth()->check())` внутри каждого метода.
   - Раздели личный кабинет на отдельные файлы в `resources/views/cabinet/` (`customer.blade.php`, `executor.blade.php`) и используй другие имена маршрутов/шаблонов (например, `signin` / `signup` вместо `auth` / `registration`).
   - Для загрузки картинок используй `Storage::disk('public')` (`storage/app/public/...`) вместо `public/uploads/...`.
   - Используй стандартное `Hash::make` / `Auth::attempt` (если ТЗ этого не запрещает) и `with()` для жадной загрузки там, где в первом проекте применялись прямые запросы.
3. **Частичное переименование методов, таблиц и контроллеров (не всех, а выборочно):**
   - **Методы и маршруты:** вместо `home` использовать `welcome` (`PageController@welcome`), вместо `services` / `executors` — `catalog` / `masters`, вместо `auth` / `registration` — `signin` / `signup`, вместо `cabinet` — `dashboard` или `profile`, вместо `store` / `destroy` — `create` / `remove`.
   - **Таблицы, модели и контроллеры (логичные синонимы для части сущностей, оставляя базовые `users`, `categories`, `subcategories`, `services`, `reviews`, `notifications` прежними):**
     - `orders` → `tasks` (`Task`, `TaskController`, `task_images`, `task_stages`) или `requests`
     - `proposals` → `offers` (`Offer`, `OfferController`) или `bids`
     - `executor_profiles` / `executor_services` → `master_profiles` / `master_services` (`MasterProfile`, `MasterProfileController`)
     - `tickets` / `ticket_messages` → `appeals` / `appeal_messages` (`Appeal`, `AppealController`)
</clone-variation-guidelines>


<one-shot-build-workflow>
# Оптимальный алгоритм сборки проекта за 1 раз (инструкция для агента)

1. **Обязательно изучи приложенные примеры и ТЗ:**
   - Пользователь в новом проекте обязательно приложит примеры интерфейса (скриншоты/макеты) и техническое задание.
   - Сначала внимательно разбери все экраны из примеров (блоки, поля форм, состав карточек, логику переходов) и требования ТЗ, а затем реализуй их с учётом `<clone-variation-guidelines>` (другая палитра, чуть иная сетка/компоновка, выборочные переименования), чтобы проект сохранил логику и удобство макетов, но не был копией первого.

2. **Соблюдай строгий порядок сборки (от фундамента к экранам, без переделок):**
   - **Шаг 1. Среда, Bootstrap и БД (MySQL):**
     - Используй **MySQL** (`DB_CONNECTION=mysql` в `.env`), а не SQLite (пустая база должна быть создана заранее в OSPanel / phpMyAdmin).
     - Соблюдай порядок миграций: родительские таблицы создавай **раньше** дочерних, чтобы не падали внешние ключи `constrained()` в MySQL.
     - Подключи локальный **Bootstrap 5.3+** (не 5.0.2, чтобы работали `rounded-4` и сетка), включи `Paginator::useBootstrapFive()` в `AppServiceProvider`, создай все миграции и сразу пропиши все Eloquent-связи в моделях.
   - **Шаг 2. Каркас, навигация и auth:** сделай `layout/` (`app`, `navbar`, `footer`), страницы входа/регистрации, логику в `UserController` и `PageController`, подключи маршруты **только через контроллеры** (без замыканий в `web.php`).
   - **Шаг 3. Все 5 публичных рубрик:** Главная, Каталог услуг (с фильтрами и пагинацией), Каталог исполнителей + публичный профиль мастера, Как это работает, Контакты + форма обратной связи. Убедись, что весь функционал **Гостя** работает сразу.
   - **Шаг 4. Админ-панель (`masterdom` / `masterdom`):** справочники (категории, подкатегории, виды услуг с безопасным удалением/деактивацией), модерация исполнителей (одобрение, отклонение с причиной, блок), пользователи, заявки, отзывы, обращения/тикеты и статистика.
   - **Шаг 5. Кабинеты и полный цикл заказа:**
     - Исполнитель: профиль + портфолио, услуги из справочника, отклики на открытые заявки.
     - Заказчик: создание/редактирование/отмена заявок с фото, выбор одного исполнителя.
     - Этапы работ с фото результата → проверка/доработка заказчиком → завершение заказа → отзыв и рейтинг → внутренние уведомления.
   - **Шаг 6. Самопроверка перед сдачей:** прогони `php -l` на изменённых файлах и `php artisan route:list`, проверь отсутствие несуществующих роутов в Blade, проверь компактность кода и соблюдение правил стиля.
</one-shot-build-workflow>
