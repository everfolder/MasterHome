<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin') }}" class="btn btn-sm rounded-3 {{ request()->routeIs('admin') ? 'btn-brand' : 'btn-outline-secondary bg-white' }}">Статистика</a>
    <a href="{{ route('admin.categories') }}" class="btn btn-sm rounded-3 {{ request()->routeIs('admin.categories') ? 'btn-brand' : 'btn-outline-secondary bg-white' }}">Категории и подкатегории</a>
    <a href="{{ route('admin.services') }}" class="btn btn-sm rounded-3 {{ request()->routeIs('admin.services') ? 'btn-brand' : 'btn-outline-secondary bg-white' }}">Виды услуг</a>
    <a href="{{ route('admin.users') }}" class="btn btn-sm rounded-3 {{ request()->routeIs('admin.users') ? 'btn-brand' : 'btn-outline-secondary bg-white' }}">Пользователи и модерация</a>
    <a href="{{ route('admin.orders') }}" class="btn btn-sm rounded-3 {{ request()->routeIs('admin.orders') ? 'btn-brand' : 'btn-outline-secondary bg-white' }}">Заявки</a>
    <a href="{{ route('admin.reviews') }}" class="btn btn-sm rounded-3 {{ request()->routeIs('admin.reviews') ? 'btn-brand' : 'btn-outline-secondary bg-white' }}">Отзывы</a>
    <a href="{{ route('admin.tickets') }}" class="btn btn-sm rounded-3 {{ request()->routeIs('admin.tickets') ? 'btn-brand' : 'btn-outline-secondary bg-white' }}">Обращения</a>
</div>
@if(session('success'))
    <div class="alert alert-success py-2 small rounded-3">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger py-2 small rounded-3">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger py-2 small rounded-3">{{ $errors->first() }}</div>
@endif
