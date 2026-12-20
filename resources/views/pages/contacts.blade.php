@extends('layout.app')
@section('title', 'Контакты — МастерДом')
@section('content')
<div class="container">
    <div class="small text-muted mb-2">
        <a href="{{ route('home') }}" class="text-decoration-none text-muted">Главная</a> / Контакты
    </div>
    <div class="mb-4">
        <div class="text-uppercase small fw-bold text-brand">Связаться с нами</div>
        <h2 class="fw-bold mb-1">Контакты</h2>
        <p class="text-muted small mb-0">Ответим на вопросы по работе платформы и поможем с решением спорных ситуаций.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Наши контакты</h5>
                <div class="mb-3 small">
                    <div class="text-muted">Адрес компании</div>
                    <div class="fw-semibold">г. Нижний Новгород, ул. Большая Покровская, д. 15</div>
                </div>
                <div class="mb-3 small">
                    <div class="text-muted">Контактный телефон</div>
                    <div class="fw-semibold">+7 (831) 200-45-67</div>
                </div>
                <div class="mb-3 small">
                    <div class="text-muted">Электронная почта</div>
                    <div class="fw-semibold">support@masterdom.ru</div>
                </div>
                <div class="rounded-3 overflow-hidden border">
                    <iframe
                        src="https://www.openstreetmap.org/export/embed.html?bbox=43.98%2C56.31%2C44.02%2C56.33&layer=mapnik"
                        style="width: 100%; height: 220px; border: 0;" loading="lazy"></iframe>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-1">Форма обратной связи</h5>
                <p class="text-muted small mb-3">Напишите нам, и администратор рассмотрит ваше обращение.</p>

                @if(session('success'))
                    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">Ваше имя *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->fio ?? '') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-semibold">Электронная почта *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Тема обращения *</label>
                        <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Текст сообщения *</label>
                        <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-brand px-4">Отправить сообщение</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
