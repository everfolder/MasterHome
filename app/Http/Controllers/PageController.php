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
        $allCategories = Category::where('is_active', true)->get();

        $catsForSort = $allCategories->all();
        foreach ($catsForSort as $cat) {
            $cat->completed_orders_count = Order::where('category_id', $cat->id)->where('status', 'Завершена')->count();
        }
        usort($catsForSort, function ($a, $b) { return $b->completed_orders_count <=> $a->completed_orders_count; });
        $categories = collect(array_slice($catsForSort, 0, 4));

        $activeUserIds = User::where('is_blocked', false)->pluck('id');
        $execsForSort = ExecutorProfile::where('moderation_status', 'approved')->whereIn('user_id', $activeUserIds)->get()->all();

        foreach ($execsForSort as $exec) {
            $reviews = Reviews::where('executor_id', $exec->user_id)->where('is_hidden', false)->get();
            $exec->sort_rating = round($reviews->avg('rating') ?? 0, 2);
            $exec->sort_positive = $reviews->where('rating', '>=', 4)->count();
            $exec->sort_completed = Order::where('executor_id', $exec->user_id)->where('status', 'Завершена')->count();
        }

        usort($execsForSort, function ($a, $b) {
            if ($a->sort_rating != $b->sort_rating) {
                return $b->sort_rating <=> $a->sort_rating;
            }
            if ($a->sort_positive != $b->sort_positive) {
                return $b->sort_positive <=> $a->sort_positive;
            }
            return $b->sort_completed <=> $a->sort_completed;
        });

        $executors = collect(array_slice($execsForSort, 0, 3));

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

        $openOrdersQuery = Order::whereIn('status', ['Открыта', 'Выбор исполнителя'])->where('is_blocked', false);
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

        $customersQuery = User::where('role', 0);
        if ($fromDate) {
            $customersQuery->where('created_at', '>=', $fromDate);
        }
        $customersCount = $customersQuery->count();

        $executorsQuery = User::where('role', 1);
        if ($fromDate) {
            $executorsQuery->where('created_at', '>=', $fromDate);
        }
        $executorsCount = $executorsQuery->count();

        $approvedQuery = ExecutorProfile::where('moderation_status', 'approved');
        if ($fromDate) {
            $approvedQuery->where('created_at', '>=', $fromDate);
        }
        $approvedExecutorsCount = $approvedQuery->count();

        $pendingExecutorsCount = ExecutorProfile::where('moderation_status', 'pending')->count();

        $ordersQuery = Order::query();
        if ($fromDate) {
            $ordersQuery->where('created_at', '>=', $fromDate);
        }
        $totalOrders = (clone $ordersQuery)->count();
        $openOrders = (clone $ordersQuery)->where('status', 'Открыта')->count();
        $activeOrders = (clone $ordersQuery)->whereIn('status', ['В работе', 'На проверке'])->count();
        $completedOrders = (clone $ordersQuery)->where('status', 'Завершена')->count();
        $cancelledOrders = (clone $ordersQuery)->where('status', 'Отменена')->count();

        $reviewsQuery = Reviews::where('is_hidden', false);
        if ($fromDate) {
            $reviewsQuery->where('created_at', '>=', $fromDate);
        }
        $avgRating = round($reviewsQuery->avg('rating') ?? 0, 1);

        $popularCategories = Category::all()->all();
        foreach ($popularCategories as $cat) {
            $catOrdersQuery = Order::where('category_id', $cat->id);
            if ($fromDate) {
                $catOrdersQuery->where('created_at', '>=', $fromDate);
            }
            $cat->orders_count = $catOrdersQuery->count();
        }
        usort($popularCategories, function ($a, $b) { return $b->orders_count <=> $a->orders_count; });
        $popularCategories = collect(array_slice($popularCategories, 0, 5));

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
