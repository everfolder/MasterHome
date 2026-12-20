<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Платформа строительных и ремонтных услуг') — МастерДом</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1">
    @stack('head')
</head>
<body>
@php($authUser = auth()->user())
<header class="header">
    <div class="container header__inner">
        <a href="{{ route('home') }}" class="logo"><span class="logo__icon">⌂</span><span>мастер<span class="g">дом</span></span></a>
        <button class="burger" type="button" aria-label="Меню">☰</button>
        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
            <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">Услуги</a>
            <a href="{{ route('executors.index') }}" class="{{ request()->routeIs('executors.*') ? 'active' : '' }}">Исполнители</a>
            <a href="{{ route('how') }}" class="{{ request()->routeIs('how') ? 'active' : '' }}">Как это работает</a>
            <a href="{{ route('contacts') }}" class="{{ request()->routeIs('contacts') ? 'active' : '' }}">Контакты</a>
        </nav>
        <div class="header__actions">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline">Войти</a>
                <a href="{{ route('register') }}" class="btn btn-primary hide-sm">Регистрация</a>
            @else
                @php($unread = $authUser->unreadNotificationsCount())
                <a href="{{ route('notifications.index') }}" class="bell" title="Уведомления">🔔@if($unread)<span class="count">{{ $unread }}</span>@endif</a>
                <a href="{{ route('cabinet') }}" class="user-chip" title="Личный кабинет">
                    <span class="avatar">@if($authUser->avatar)<img src="{{ asset($authUser->avatar) }}" alt="">@else{{ $authUser->initials() }}@endif</span>
                    <span class="hide-sm">Личный кабинет</span>
                </a>
            @endguest
        </div>
    </div>
</header>
