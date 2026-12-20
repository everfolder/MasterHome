@extends('layout.app')

@section('title', 'Админ-панель — МастерДом')

@section('content')
<div class="container">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-2">Административная панель</h4>
            <p class="text-muted mb-0">Добро пожаловать, {{ auth()->user()->fio }}.</p>
        </div>
    </div>
</div>
@endsection
