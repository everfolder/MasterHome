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
