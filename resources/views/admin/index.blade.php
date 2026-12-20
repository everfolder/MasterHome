@extends('layout.app')
@section('title', 'Админ-панель — МастерДом')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Административная панель</h3>
    <p class="text-muted small mb-3">Управление справочниками, пользователями и модерацией</p>
    @include('admin.nav')
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Пользователей</div>
                <div class="fs-3 fw-bold">{{ $usersCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Категорий</div>
                <div class="fs-3 fw-bold">{{ $categoriesCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Видов услуг</div>
                <div class="fs-3 fw-bold">{{ $servicesCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">На модерации</div>
                <div class="fs-3 fw-bold text-brand">{{ $pendingExecutorsCount }}</div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
        <h5 class="fw-bold mb-3">Последние обращения с формы контактов</h5>
        @forelse($messages as $msg)
            <div class="py-2 border-bottom small">
                <div class="d-flex justify-content-between">
                    <strong>{{ $msg->subject }}</strong>
                    <span class="text-muted">{{ $msg->created_at->format('d.m.Y H:i') }}</span>
                </div>
                <div class="text-muted">{{ $msg->name }} ({{ $msg->email }})</div>
                <div class="mt-1">{{ $msg->message }}</div>
            </div>
        @empty
            <p class="text-muted small mb-0">Обращений пока нет.</p>
        @endforelse
    </div>
</div>
@endsection
