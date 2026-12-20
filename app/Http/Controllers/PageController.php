<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\ExecutorProfile;
use App\Models\ExecutorService;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;

class PageController extends Controller
{
    public function home()
    {
        $categories = Category::where('is_active', true)->limit(4)->get();
        $allCategories = Category::where('is_active', true)->get();
        $executors = ExecutorProfile::where('moderation_status', 'approved')->limit(3)->get();
        $orders = Order::where('status', 'Открыта')->where('is_blocked', false)->latest()->limit(3)->get();
        return view('pages.home', compact('categories', 'allCategories', 'executors', 'orders'));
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
        return view('pages.registration');
    }

    public function cabinet()
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $profile = ExecutorProfile::where('user_id', auth()->id())->first();
        $categories = Category::where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();
        $myServices = ExecutorService::where('user_id', auth()->id())->get();
        return view('pages.cabinet', compact('profile', 'categories', 'services', 'myServices'));
    }

    public function admin()
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $usersCount = User::count();
        $categoriesCount = Category::count();
        $servicesCount = Service::count();
        $pendingExecutorsCount = ExecutorProfile::where('moderation_status', 'pending')->count();
        $messages = ContactMessage::latest()->limit(10)->get();
        return view('admin.index', compact('usersCount', 'categoriesCount', 'servicesCount', 'pendingExecutorsCount', 'messages'));
    }
}
