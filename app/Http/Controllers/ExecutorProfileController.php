<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ExecutorProfile;
use App\Models\Order;
use App\Models\Reviews;
use App\Models\User;
use Illuminate\Http\Request;

class ExecutorProfileController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $activeUserIds = User::where('is_blocked', false)->pluck('id');

        $query = ExecutorProfile::where('moderation_status', 'approved')
            ->whereIn('user_id', $activeUserIds);

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->q) {
            $userIds = User::where('fio', 'like', '%' . $request->q . '%')->pluck('id');
            $query->where(function ($q) use ($request, $userIds) {
                $q->where('org_name', 'like', '%' . $request->q . '%')
                    ->orWhere('description', 'like', '%' . $request->q . '%')
                    ->orWhereIn('user_id', $userIds);
            });
        }

        $executors = $query->paginate(9)->withQueryString();
        return view('pages.executors', compact('executors', 'categories'));
    }

    public function show($id)
    {
        $profile = ExecutorProfile::where('id', $id)->orWhere('user_id', $id)->firstOrFail();
        $reviews = Reviews::where('executor_id', $profile->user_id)->where('is_hidden', false)->latest()->get();
        $completedCount = Order::where('executor_id', $profile->user_id)->where('status', 'Завершена')->count();
        return view('pages.executor_show', compact('profile', 'reviews', 'completedCount'));
    }
}
