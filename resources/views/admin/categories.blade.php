@extends('layout.app')
@section('title', 'Категории и подкатегории — Админ-панель')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Категории и подкатегории</h3>
    <p class="text-muted small mb-3">Добавление и настройка разделов каталога</p>
    @include('admin.nav')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Добавить категорию</h5>
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Название *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Описание *</label>
                        <textarea name="description" rows="2" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Изображение (необязательно)</label>
                        <input type="file" name="image" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Добавить категорию</button>
                </form>
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Добавить подкатегорию</h5>
                <form action="{{ route('admin.subcategories.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Категория *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Название подкатегории *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Добавить подкатегорию</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Список категорий</h5>
                @forelse($categories as $cat)
                    <div class="py-2 border-bottom">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold">{{ $cat->title }}
                                    @if(!$cat->is_active)
                                        <span class="badge bg-secondary">Скрыта</span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $cat->description }}</div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#editCat{{ $cat->id }}">Изменить</button>
                                <form action="{{ route('admin.categories.toggle', $cat->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">{{ $cat->is_active ? 'Выкл' : 'Вкл' }}</button>
                                </form>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Удалить категорию?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                                </form>
                            </div>
                        </div>
                        <div class="collapse mt-2" id="editCat{{ $cat->id }}">
                            <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data" class="p-2 bg-light rounded-3">
                                @csrf
                                @method('PUT')
                                <div class="row g-2">
                                    <div class="col-md-5"><input type="text" name="title" class="form-control form-control-sm" value="{{ $cat->title }}" required></div>
                                    <div class="col-md-5"><input type="text" name="description" class="form-control form-control-sm" value="{{ $cat->description }}" required></div>
                                    <div class="col-md-2"><button type="submit" class="btn btn-brand btn-sm w-100">Ок</button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Категорий пока нет.</p>
                @endforelse
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Список подкатегорий</h5>
                @forelse($subcategories as $sub)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom gap-2 small">
                        <div>
                            <strong>{{ $sub->title }}</strong>
                            <span class="text-muted">({{ $sub->category->title ?? '—' }})</span>
                            @if(!$sub->is_active)
                                <span class="badge bg-secondary">Скрыта</span>
                            @endif
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <form action="{{ route('admin.subcategories.toggle', $sub->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm">{{ $sub->is_active ? 'Выкл' : 'Вкл' }}</button>
                            </form>
                            <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('Удалить подкатегорию?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Подкатегорий пока нет.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
