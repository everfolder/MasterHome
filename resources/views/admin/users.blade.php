@extends('layout.app')
@section('title', 'Пользователи и модерация — Админ-панель')
@section('content')
<div class="container">
    <h3 class="fw-bold mb-1">Пользователи и модерация исполнителей</h3>
    <p class="text-muted small mb-3">Управление аккаунтами и проверка профилей мастеров</p>
    @include('admin.nav')
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h5 class="fw-bold mb-3">Профили исполнителей</h5>
        @forelse($profiles as $profile)
            <div class="py-3 border-bottom">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <div class="fw-bold">{{ $profile->org_name ?: ($profile->user->fio ?? 'Исполнитель') }}
                            <span class="badge bg-light text-dark border">{{ $profile->moderation_status }}</span>
                        </div>
                        <div class="small text-muted">{{ $profile->city }} · {{ $profile->category->title ?? '—' }} · {{ $profile->contacts }}</div>
                        <div class="small mt-1">{{ $profile->description }}</div>
                        @if($profile->rejection_reason)
                            <div class="small text-danger mt-1">Причина отклонения: {{ $profile->rejection_reason }}</div>
                        @endif
                    </div>
                    <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                        <form action="{{ route('admin.executors.moderate', $profile->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn btn-brand btn-sm">Одобрить</button>
                        </form>
                        <form action="{{ route('admin.executors.moderate', $profile->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Причина" style="width: 140px;">
                            <button type="submit" class="btn btn-outline-warning btn-sm">Отклонить</button>
                        </form>
                        <form action="{{ route('admin.executors.moderate', $profile->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="blocked">
                            <button type="submit" class="btn btn-outline-danger btn-sm">Блок</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted small mb-0">Профилей исполнителей пока нет.</p>
        @endforelse
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-3">Все пользователи</h5>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr class="small text-muted">
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Логин</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="small">
                    @foreach($users as $u)
                        <tr>
                            <td>{{ $u->id }}</td>
                            <td>{{ $u->fio }}</td>
                            <td>{{ $u->login }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->role == 2 ? 'Админ' : ($u->role == 1 ? 'Исполнитель' : 'Заказчик') }}</td>
                            <td>
                                @if($u->is_blocked)
                                    <span class="badge bg-danger">Заблокирован</span>
                                @else
                                    <span class="badge bg-success">Активен</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($u->role != 2)
                                    <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                                            {{ $u->is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $users->links() }}</div>
    </div>
</div>
@endsection
