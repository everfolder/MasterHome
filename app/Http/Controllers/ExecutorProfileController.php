<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ExecutorProfile;
use App\Models\ExecutorService;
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

        $query = ExecutorProfile::where('moderation_status', 'approved')->whereIn('user_id', $activeUserIds);

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->q) {
            $userIds = User::where('fio', 'like', '%' . $request->q . '%')->pluck('id');
            $query->where(function ($q) use ($request, $userIds) {
                $q->where('org_name', 'like', '%' . $request->q . '%')->orWhere('description', 'like', '%' . $request->q . '%')->orWhereIn('user_id', $userIds);
            });
        }
        if ($request->rating_min) {
            $minRating = (float) $request->rating_min;
            $ratedUserIds = [];
            $allReviews = Reviews::where('is_hidden', false)->get();
            $byExecutor = [];
            foreach ($allReviews as $rev) {
                $byExecutor[$rev->executor_id][] = $rev->rating;
            }
            foreach ($byExecutor as $execId => $ratings) {
                $avg = round(array_sum($ratings) / count($ratings), 1);
                if ($avg >= $minRating) {
                    $ratedUserIds[] = $execId;
                }
            }
            $query->whereIn('user_id', $ratedUserIds);
        }
        if ($request->price_min) {
            $priceUserIds = ExecutorService::where('min_price', '>=', $request->price_min)->pluck('user_id');
            $query->whereIn('user_id', $priceUserIds);
        }
        if ($request->price_max) {
            $priceUserIds = ExecutorService::where('min_price', '<=', $request->price_max)->pluck('user_id');
            $query->whereIn('user_id', $priceUserIds);
        }

        $executors = $query->paginate(9)->withQueryString();
        return view('pages.executors', ['executors' => $executors, 'categories' => $categories]);
    }

    public function show($id)
    {
        $profile = ExecutorProfile::where('id', $id)->orWhere('user_id', $id)->firstOrFail();
        $reviews = Reviews::where('executor_id', $profile->user_id)->where('is_hidden', false)->latest()->get();
        $completedCount = Order::where('executor_id', $profile->user_id)->where('status', 'Завершена')->count();
        return view('pages.executor_show', ['profile' => $profile, 'reviews' => $reviews, 'completedCount' => $completedCount]);
    }

    public function moderate(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $request->validate([
            'status' => ['required', 'in:approved,rejected,blocked'],
            'rejection_reason' => ['nullable', 'string', 'max:255'],
        ]);
        $profile = ExecutorProfile::findOrFail($id);
        $profile->moderation_status = $request->status;
        $profile->rejection_reason = $request->status == 'rejected' ? $request->rejection_reason : null;
        $profile->save();
        NotificationController::notify($profile->user_id, 'moderation', 'Статус модерации вашего профиля изменён на: ' . $profile->moderation_status);
        return back()->with('success', 'Статус профиля исполнителя обновлён');
    }

    public function saveProfile(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $profile = ExecutorProfile::where('user_id', auth()->id())->first();
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'org_name' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'contacts' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'avatar' => [($profile && $profile->avatar_path) ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if (!$profile) {
            $profile = new ExecutorProfile();
            $profile->user_id = auth()->id();
        }
        $profile->category_id = $request->category_id;
        $profile->org_name = $request->org_name;
        $profile->city = $request->city;
        $profile->contacts = $request->contacts;
        $profile->description = $request->description;
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/avatars'), $name);
            $profile->avatar_path = 'uploads/avatars/' . $name;
        }
        $profile->moderation_status = 'pending';
        $profile->rejection_reason = null;
        $profile->save();
        return back()->with('success', 'Профиль сохранён и отправлен на модерацию');
    }
}
