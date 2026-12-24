@extends('layout.app')
@section('title', 'Виды услуг — Админ-панель')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Справочник видов услуг</h3>
    <p class="text-muted small mb-3">Общий список услуг, из которого исполнители выбирают свои предложения</p>
    @include('admin.nav')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Добавить вид услуги</h5>
                <form action="{{ route('admin.services.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Подкатегория *</label>
                        <select name="subcategory_id" class="form-select" required>
                            @foreach($subcategories as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->category->title ?? '' }} → {{ $sub->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Название услуги *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Описание *</label>
                        <textarea name="description" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Добавить услугу</button>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Список видов услуг</h5>
                @forelse($services as $srv)
                    <div class="py-2 border-bottom">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold">{{ $srv->title }}
                                    @if(!$srv->is_active)
                                        <span class="badge bg-secondary">Скрыта</span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $srv->subcategory->category->title ?? '' }} → {{ $srv->subcategory->title ?? '' }}</div>
                                <div class="small text-muted">{{ $srv->description }}</div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#editSrv{{ $srv->id }}">Изменить</button>
                                <form action="{{ route('admin.services.toggle', $srv->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">{{ $srv->is_active ? 'Выкл' : 'Вкл' }}</button>
                                </form>
                                <form action="{{ route('admin.services.destroy', $srv->id) }}" method="POST" onsubmit="return confirm('Удалить вид услуги?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                                </form>
                            </div>
                        </div>
                        <div class="collapse mt-2" id="editSrv{{ $srv->id }}">
                            <form action="{{ route('admin.services.update', $srv->id) }}" method="POST" class="p-2 bg-light rounded-3">
                                @csrf
                                @method('PUT')
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <select name="subcategory_id" class="form-select form-select-sm" required>
                                            @foreach($subcategories as $sub)
                                                <option value="{{ $sub->id }}" {{ $srv->subcategory_id == $sub->id ? 'selected' : '' }}>{{ $sub->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3"><input type="text" name="title" class="form-control form-control-sm" value="{{ $srv->title }}" required></div>
                                    <div class="col-md-3"><input type="text" name="description" class="form-control form-control-sm" value="{{ $srv->description }}" required></div>
                                    <div class="col-md-2"><button type="submit" class="btn btn-brand btn-sm w-100">Ок</button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Видов услуг пока нет.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
