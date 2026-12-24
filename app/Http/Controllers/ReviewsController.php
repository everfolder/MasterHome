<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Reviews;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    public function store(Request $request, $orderId)
    {
        if (!auth()->check() || auth()->user()->role != 0 || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::where('id', $orderId)->where('customer_id', auth()->id())->firstOrFail();
        if ($order->status != 'Завершена') {
            return back()->with('error', 'Отзыв можно оставить только после завершения заказа');
        }
        if (Reviews::where('order_id', $order->id)->exists()) {
            return back()->with('error', 'Вы уже оставили отзыв по этому заказу');
        }
        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string'],
        ]);
        $review = new Reviews();
        $review->order_id = $order->id;
        $review->executor_id = $order->executor_id;
        $review->customer_id = auth()->id();
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->is_hidden = false;
        $review->save();
        if ($order->executor_id) {
            NotificationController::notify($order->executor_id, 'review', 'Вы получили новый отзыв с оценкой ' . $review->rating . '★');
        }
        return back()->with('success', 'Спасибо! Ваш отзыв опубликован');
    }

    public function adminIndex(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $query = Reviews::query();
        if ($request->rating) {
            $query->where('rating', $request->rating);
        }
        if ($request->executor_id) {
            $query->where('executor_id', $request->executor_id);
        }
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }
        $reviews = $query->latest()->paginate(15)->withQueryString();
        $executors = \App\Models\User::where('role', 1)->get();
        return view('admin.reviews', ['reviews' => $reviews, 'executors' => $executors]);
    }

    public function toggleHide(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $review = Reviews::findOrFail($id);
        if (!$review->is_hidden) {
            $request->validate(['hide_reason' => ['required', 'string', 'max:255']]);
            $review->is_hidden = true;
            $review->hide_reason = $request->hide_reason;
        } else {
            $review->is_hidden = false;
            $review->hide_reason = null;
        }
        $review->save();
        return back()->with('success', $review->is_hidden ? 'Отзыв скрыт' : 'Отзыв восстановлен');
    }
}
