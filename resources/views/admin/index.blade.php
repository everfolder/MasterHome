@extends('layout.app')
@section('title', 'Админ-панель — МастерДом')
@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Административная панель</h3>
            <p class="text-muted small mb-0">Статистика платформы, управление справочниками и модерация</p>
        </div>
        <form action="{{ route('admin') }}" method="GET" class="d-flex gap-2">
            <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $period == 'all' ? 'selected' : '' }}>Весь период</option>
                <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Текущий месяц</option>
                <option value="3months" {{ $period == '3months' ? 'selected' : '' }}>Последние 3 месяца</option>
                <option value="6months" {{ $period == '6months' ? 'selected' : '' }}>Последние 6 месяцев</option>
                <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Текущий год</option>
            </select>
        </form>
    </div>
    @include('admin.nav')

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Заказчиков</div>
                <div class="fs-3 fw-bold">{{ $customersCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Исполнителей (одобрено)</div>
                <div class="fs-3 fw-bold">{{ $executorsCount }} <span class="fs-6 text-brand">({{ $approvedExecutorsCount }})</span></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">На модерации</div>
                <div class="fs-3 fw-bold text-warning">{{ $pendingExecutorsCount }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small">Средний рейтинг</div>
                <div class="fs-3 fw-bold text-warning">★ {{ $avgRating > 0 ? $avgRating : '—' }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-3">Статистика по заявкам (всего: {{ $totalOrders }})</h5>
                <div class="mb-3" style="max-height: 240px;">
                    <canvas id="ordersChart"></canvas>
                </div>
                @php $maxOrd = max($totalOrders, 1); @endphp
                <div class="mb-2 small">
                    <div class="d-flex justify-content-between"><span>Открытые</span><strong>{{ $openOrders }}</strong></div>
                    <div class="progress" style="height: 8px;"><div class="progress-bar bg-success" style="width: {{ ($openOrders / $maxOrd) * 100 }}%"></div></div>
                </div>
                <div class="mb-2 small">
                    <div class="d-flex justify-content-between"><span>Активные (в работе / на проверке)</span><strong>{{ $activeOrders }}</strong></div>
                    <div class="progress" style="height: 8px;"><div class="progress-bar bg-primary" style="width: {{ ($activeOrders / $maxOrd) * 100 }}%"></div></div>
                </div>
                <div class="mb-2 small">
                    <div class="d-flex justify-content-between"><span>Завершённые</span><strong>{{ $completedOrders }}</strong></div>
                    <div class="progress" style="height: 8px;"><div class="progress-bar bg-info" style="width: {{ ($completedOrders / $maxOrd) * 100 }}%"></div></div>
                </div>
                <div class="small">
                    <div class="d-flex justify-content-between"><span>Отменённые</span><strong>{{ $cancelledOrders }}</strong></div>
                    <div class="progress" style="height: 8px;"><div class="progress-bar bg-secondary" style="width: {{ ($cancelledOrders / $maxOrd) * 100 }}%"></div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-3">Популярные категории</h5>
                <div class="mb-3" style="max-height: 240px;">
                    <canvas id="categoriesChart"></canvas>
                </div>
                @forelse($popularCategories as $cat)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                        <span>{{ $cat->title }}</span>
                        <span class="badge bg-light text-dark border">{{ $cat->orders_count }} заявок</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Категорий пока нет.</p>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        if (typeof Chart !== 'undefined') {
            new Chart(document.getElementById('ordersChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Открытые', 'Активные', 'Завершённые', 'Отменённые'],
                    datasets: [{
                        data: [{{ $openOrders }}, {{ $activeOrders }}, {{ $completedOrders }}, {{ $cancelledOrders }}],
                        backgroundColor: ['#198754', '#0d6efd', '#0dcaf0', '#6c757d']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            new Chart(document.getElementById('categoriesChart'), {
                type: 'bar',
                data: {
                    labels: @json($popularCategories->pluck('title')),
                    datasets: [{
                        label: 'Заявок',
                        data: @json($popularCategories->pluck('orders_count')),
                        backgroundColor: '#108a65',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    </script>

    <div class="card border-0 shadow-sm rounded-4 p-4">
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
