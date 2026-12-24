<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\ExecutorProfile;
use App\Models\ExecutorService;
use App\Models\Order;
use App\Models\Reviews;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['orders as completed_orders_count' => fn($q) => $q->where('status', 'Завершена')])
            ->orderByDesc('completed_orders_count')
            ->limit(4)
            ->get();
        $allCategories = Category::where('is_active', true)->get();

        $activeUserIds = User::where('is_blocked', false)->pluck('id');
        $completedByExecutor = Order::where('status', 'Завершена')
            ->whereNotNull('executor_id')
            ->selectRaw('executor_id, COUNT(*) as cnt')
            ->groupBy('executor_id')
            ->pluck('cnt', 'executor_id');

        $executors = ExecutorProfile::with(['user.reviewsReceived', 'user.executorServices', 'category'])
            ->where('moderation_status', 'approved')
            ->whereIn('user_id', $activeUserIds)
            ->get()
            ->sortByDesc(function ($exec) use ($completedByExecutor) {
                $reviews = $exec->user ? $exec->user->reviewsReceived->where('is_hidden', false) : collect();
                $avgRating = round($reviews->avg('rating') ?? 0, 2);
                $positiveCount = $reviews->where('rating', '>=', 4)->count();
                $completedCount = (int) ($completedByExecutor[$exec->user_id] ?? 0);
                return [$avgRating, $positiveCount, $completedCount];
            })
            ->take(3)
            ->values();

        $orders = Order::where('status', 'Открыта')->where('is_blocked', false)->latest()->limit(3)->get();
        return view('pages.home', ['categories' => $categories, 'allCategories' => $allCategories, 'executors' => $executors, 'orders' => $orders]);
    }

    public function how()
    {
        return view('pages.how');
    }

    public function contacts()
    {
        return view('pages.contacts');
    }

    public function auth()
    {
        return view('pages.auth');
    }

    public function registration()
    {
        $categories = Category::where('is_active', true)->get();
        return view('pages.registration', ['categories' => $categories]);
    }

    public function cabinet(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $profile = ExecutorProfile::where('user_id', auth()->id())->first();
        $categories = Category::where('is_active', true)->get();
        $subcategories = \App\Models\Subcategory::where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();
        $myServices = ExecutorService::where('user_id', auth()->id())->get();

        $ordersQuery = Order::where('customer_id', auth()->id());
        if ($request->status) {
            $ordersQuery->where('status', $request->status);
        }
        $myOrders = $ordersQuery->latest()->get();
        $executorOrders = Order::where('executor_id', auth()->id())->latest()->get();

        $openOrdersQuery = Order::where('status', 'Открыта')->where('is_blocked', false);
        if ($request->order_category_id) {
            $openOrdersQuery->where('category_id', $request->order_category_id);
        }
        if ($request->order_subcategory_id) {
            $openOrdersQuery->where('subcategory_id', $request->order_subcategory_id);
        }
        if ($request->order_city) {
            $openOrdersQuery->where('city', 'like', '%' . $request->order_city . '%');
        }
        if ($request->order_budget_min) {
            $openOrdersQuery->where('budget_max', '>=', $request->order_budget_min);
        }
        if ($request->order_budget_max) {
            $openOrdersQuery->where('budget_min', '<=', $request->order_budget_max);
        }
        if ($request->order_date) {
            $openOrdersQuery->whereDate('created_at', $request->order_date);
        }
        $openOrders = $openOrdersQuery->latest()->get();

        return view('pages.cabinet', ['profile' => $profile, 'categories' => $categories, 'subcategories' => $subcategories, 'services' => $services, 'myServices' => $myServices, 'myOrders' => $myOrders, 'executorOrders' => $executorOrders, 'openOrders' => $openOrders]);
    }

    public function admin(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $period = $request->period ?: 'all';
        $fromDate = null;
        if ($period == 'month') {
            $fromDate = now()->startOfMonth();
        } elseif ($period == '3months') {
            $fromDate = now()->subMonths(3);
        } elseif ($period == '6months') {
            $fromDate = now()->subMonths(6);
        } elseif ($period == 'year') {
            $fromDate = now()->startOfYear();
        }

        $customersCount = User::where('role', 0)->when($fromDate, fn($q) => $q->where('created_at', '>=', $fromDate))->count();
        $executorsCount = User::where('role', 1)->when($fromDate, fn($q) => $q->where('created_at', '>=', $fromDate))->count();
        $approvedExecutorsCount = ExecutorProfile::where('moderation_status', 'approved')->when($fromDate, fn($q) => $q->where('created_at', '>=', $fromDate))->count();
        $pendingExecutorsCount = ExecutorProfile::where('moderation_status', 'pending')->count();

        $ordersQuery = Order::when($fromDate, fn($q) => $q->where('created_at', '>=', $fromDate));
        $totalOrders = (clone $ordersQuery)->count();
        $openOrders = (clone $ordersQuery)->where('status', 'Открыта')->count();
        $activeOrders = (clone $ordersQuery)->whereIn('status', ['В работе', 'На проверке'])->count();
        $completedOrders = (clone $ordersQuery)->where('status', 'Завершена')->count();
        $cancelledOrders = (clone $ordersQuery)->where('status', 'Отменена')->count();

        $avgRating = round(Reviews::where('is_hidden', false)->when($fromDate, fn($q) => $q->where('created_at', '>=', $fromDate))->avg('rating') ?? 0, 1);
        $popularCategories = Category::withCount(['orders' => function ($q) use ($fromDate) {
            if ($fromDate) {
                $q->where('created_at', '>=', $fromDate);
            }
        }])->orderByDesc('orders_count')->limit(5)->get();

        $messages = ContactMessage::latest()->limit(10)->get();
        return view('admin.index', [
            'period' => $period,
            'customersCount' => $customersCount,
            'executorsCount' => $executorsCount,
            'approvedExecutorsCount' => $approvedExecutorsCount,
            'pendingExecutorsCount' => $pendingExecutorsCount,
            'totalOrders' => $totalOrders,
            'openOrders' => $openOrders,
            'activeOrders' => $activeOrders,
            'completedOrders' => $completedOrders,
            'cancelledOrders' => $cancelledOrders,
            'avgRating' => $avgRating,
            'popularCategories' => $popularCategories,
            'messages' => $messages,
        ]);
    }
}
