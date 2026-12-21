@extends('layout.app')
@section('title', 'Уведомления — МастерДом')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-1">Уведомления</h3>
            <p class="text-muted small mb-0">События по вашим заявкам, предложениям и аккаунту</p>
        </div>
        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3">Отметить все прочитанными</button>
        </form>
    </div>
    @if(session('success'))
        <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
    @endif
    <div class="card border-0 shadow-sm rounded-4 p-3">
        @forelse($notifications as $item)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom gap-2 {{ $item->is_read ? 'text-muted' : 'fw-semibold' }}">
                <div class="small">
                    @if(!$item->is_read)
                        <span class="badge bg-success me-1">Новое</span>
                    @endif
                    {{ $item->message }}
                    <span class="text-muted fw-normal ms-2">{{ $item->created_at->format('d.m.Y H:i') }}</span>
                </div>
                @if(!$item->is_read)
                    <form action="{{ route('notifications.read', $item->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-success btn-sm">Прочитано</button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-muted small mb-0 p-2">Уведомлений пока нет.</p>
        @endforelse
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
</div>
@endsection
