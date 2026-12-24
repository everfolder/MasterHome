<nav class="navbar navbar-expand-xl bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold fs-4 flex-shrink-0" href="{{ route('home') }}">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 me-2" style="width: 36px; height: 36px; background-color: #108a65; color: #fff;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4z"/>
                </svg>
            </span>
            <span>мастер<span class="text-brand">дом</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Меню">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-xl-0 gap-xl-2 gap-xxl-3">
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ request()->routeIs('home') ? 'text-brand fw-semibold' : '' }}" href="{{ route('home') }}">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ request()->routeIs('services') ? 'text-brand fw-semibold' : '' }}" href="{{ route('services') }}">Услуги</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ request()->routeIs('executors*') ? 'text-brand fw-semibold' : '' }}" href="{{ route('executors') }}">Исполнители</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ request()->routeIs('how') ? 'text-brand fw-semibold' : '' }}" href="{{ route('how') }}">Как это работает</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap {{ request()->routeIs('contacts') ? 'text-brand fw-semibold' : '' }}" href="{{ route('contacts') }}">Контакты</a>
                </li>
            </ul>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-xl-0">
                @auth
                    @php
                        $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 position-relative text-nowrap flex-shrink-0" title="Уведомления">
                        Увед.
                        @if($unreadCount > 0)
                            <span class="badge bg-danger rounded-pill">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 text-nowrap flex-shrink-0">Поддержка</a>
                    @if(auth()->user()->role == 2)
                        <a href="{{ route('admin') }}" class="btn btn-outline-success btn-sm rounded-3 text-nowrap flex-shrink-0">Админ-панель</a>
                    @endif
                    <a href="{{ route('cabinet') }}" class="d-inline-flex align-items-center gap-2 px-1 text-decoration-none text-dark flex-shrink-0" title="{{ auth()->user()->fio }}">
                        @if(auth()->user()->executorProfile?->avatar_path)
                            <img src="{{ asset(auth()->user()->executorProfile->avatar_path) }}" class="rounded-circle flex-shrink-0 border" style="width: 32px; height: 32px; object-fit: cover;" alt="{{ auth()->user()->fio }}">
                        @else
                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold small text-secondary flex-shrink-0" style="width: 32px; height: 32px; background-color: #f0ece3;">
                                {{ mb_substr(auth()->user()->fio, 0, 2) }}
                            </span>
                        @endif
                        <span class="small fw-semibold text-truncate" style="max-width: 150px;">{{ auth()->user()->fio }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0 flex-shrink-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3 text-nowrap">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('auth') }}" class="btn btn-outline-secondary rounded-3 px-3 text-nowrap flex-shrink-0">Войти</a>
                    <a href="{{ route('registration') }}" class="btn btn-brand rounded-3 px-3 text-nowrap flex-shrink-0">Регистрация</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
