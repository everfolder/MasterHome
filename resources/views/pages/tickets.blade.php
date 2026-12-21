@extends('layout.app')
@section('title', 'Мои обращения — МастерДом')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Обращения в поддержку</h3>
    <p class="text-muted small mb-4">Задайте вопрос или сообщите о проблеме с заказом</p>
    @if(session('success'))
        <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small rounded-3">{{ $errors->first() }}</div>
    @endif
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Новое обращение</h5>
                <form action="{{ route('tickets.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Тема *</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Связанный заказ (необязательно)</label>
                        <select name="order_id" class="form-select">
                            <option value="">Без привязки к заказу</option>
                            @foreach($orders as $ord)
                                <option value="{{ $ord->id }}">#{{ $ord->id }} — {{ $ord->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Описание проблемы *</label>
                        <textarea name="description" rows="4" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Отправить обращение</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Список обращений</h5>
                @forelse($tickets as $t)
                    <div class="py-2 border-bottom d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <a href="{{ route('tickets.show', $t->id) }}" class="fw-bold text-decoration-none text-dark">{{ $t->subject }}</a>
                            <div class="small text-muted">{{ $t->created_at->format('d.m.Y H:i') }} · Статус: <span class="badge bg-light text-dark border">{{ $t->status }}</span></div>
                        </div>
                        <a href="{{ route('tickets.show', $t->id) }}" class="btn btn-outline-secondary btn-sm">Открыть</a>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Обращений пока нет.</p>
                @endforelse
                <div class="mt-3">{{ $tickets->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
