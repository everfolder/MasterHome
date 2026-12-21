<?php

namespace App\Http\Controllers;

use App\Models\ExecutorProfile;
use App\Models\ExecutorService;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Proposals;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProposalsController extends Controller
{
    public function store(Request $request, $orderId)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $profile = ExecutorProfile::where('user_id', auth()->id())->first();
        if (!$profile || $profile->moderation_status != 'approved') {
            return back()->with('error', 'Отправлять предложения можно только после прохождения модерации профиля');
        }
        $order = Order::where('id', $orderId)->where('is_blocked', false)->firstOrFail();
        if (!in_array($order->status, ['Открыта', 'Выбор исполнителя'])) {
            return back()->with('error', 'Заявка уже закрыта для новых предложений');
        }
        $exists = Proposals::where('order_id', $order->id)
            ->where('executor_id', auth()->id())
            ->where('status', 'pending')
            ->exists();
        if ($exists) {
            return back()->with('error', 'Вы уже отправили активное предложение по этой заявке');
        }
        $serviceIds = Service::where('subcategory_id', $order->subcategory_id)->pluck('id');
        $hasMatchingService = ExecutorService::where('user_id', auth()->id())->whereIn('service_id', $serviceIds)->exists();
        if (!$hasMatchingService) {
            return back()->with('error', 'Добавьте в кабинете услугу из подкатегории этой заявки, чтобы откликнуться');
        }
        $request->validate([
            'price' => ['required', 'numeric', 'min:1'],
            'estimated_terms' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'comment' => ['nullable', 'string'],
        ]);
        $proposal = new Proposals();
        $proposal->order_id = $order->id;
        $proposal->executor_id = auth()->id();
        $proposal->price = $request->price;
        $proposal->estimated_terms = $request->estimated_terms;
        $proposal->description = $request->description;
        $proposal->comment = $request->comment;
        $proposal->status = 'pending';
        $proposal->save();
        if ($order->status == 'Открыта') {
            $order->status = 'Выбор исполнителя';
            $order->save();
        }
        NotificationController::notify($order->customer_id, 'proposal', 'Поступило новое предложение по заявке «' . $order->title . '»');
        return back()->with('success', 'Предложение отправлено заказчику');
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $proposal = Proposals::where('id', $id)->where('executor_id', auth()->id())->firstOrFail();
        if ($proposal->status != 'pending') {
            return back()->with('error', 'Нельзя редактировать предложение после рассмотрения');
        }
        $request->validate([
            'price' => ['required', 'numeric', 'min:1'],
            'estimated_terms' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'comment' => ['nullable', 'string'],
        ]);
        $proposal->price = $request->price;
        $proposal->estimated_terms = $request->estimated_terms;
        $proposal->description = $request->description;
        $proposal->comment = $request->comment;
        $proposal->save();
        return back()->with('success', 'Предложение обновлено');
    }

    public function withdraw($id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $proposal = Proposals::where('id', $id)->where('executor_id', auth()->id())->firstOrFail();
        if ($proposal->status != 'pending') {
            return back()->with('error', 'Нельзя отозвать это предложение');
        }
        $proposal->status = 'withdrawn';
        $proposal->save();
        return back()->with('success', 'Предложение отозвано');
    }

    public function accept($id)
    {
        if (!auth()->check() || auth()->user()->role != 0 || auth()->user()->is_blocked) {
            abort(403);
        }
        $proposal = Proposals::findOrFail($id);
        $ok = DB::transaction(function () use ($proposal) {
            $order = Order::where('id', $proposal->order_id)->where('customer_id', auth()->id())->lockForUpdate()->firstOrFail();
            if (!in_array($order->status, ['Открыта', 'Выбор исполнителя']) || $order->executor_id) {
                return false;
            }
            $oldStatus = $order->status;
            $order->executor_id = $proposal->executor_id;
            $order->status = 'В работе';
            $order->save();
            $proposal->status = 'accepted';
            $proposal->save();
            $others = Proposals::where('order_id', $order->id)->where('id', '!=', $proposal->id)->where('status', 'pending')->get();
            foreach ($others as $other) {
                $other->status = 'rejected';
                $other->save();
                NotificationController::notify($other->executor_id, 'proposal', 'Ваше предложение по заявке «' . $order->title . '» отклонено');
            }
            $history = new OrderStatusHistory();
            $history->order_id = $order->id;
            $history->user_id = auth()->id();
            $history->old_status = $oldStatus;
            $history->new_status = 'В работе';
            $history->comment = 'Выбран исполнитель';
            $history->save();
            NotificationController::notify($proposal->executor_id, 'proposal', 'Ваше предложение по заявке «' . $order->title . '» принято!');
            return true;
        });
        if (!$ok) {
            return back()->with('error', 'Исполнитель по этой заявке уже выбран');
        }
        return back()->with('success', 'Исполнитель выбран! Заказ переведён в работу');
    }
}
