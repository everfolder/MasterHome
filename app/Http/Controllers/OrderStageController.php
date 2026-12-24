<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStage;
use App\Models\StageImage;
use Illuminate\Http\Request;

class OrderStageController extends Controller
{
    public function store(Request $request, $orderId)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::where('id', $orderId)->where('executor_id', auth()->id())->firstOrFail();
        if ($order->status != 'В работе') {
            return back()->with('error', 'Этапы можно добавлять только для заказа в работе');
        }
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'planned_end_date' => ['required', 'date'],
            'price' => ['required', 'numeric', 'min:1'],
        ]);
        $stage = new OrderStage();
        $stage->order_id = $order->id;
        $stage->title = $request->title;
        $stage->description = $request->description;
        $stage->planned_end_date = $request->planned_end_date;
        $stage->price = $request->price;
        $stage->status = 'planned';
        $stage->save();
        NotificationController::notify($order->customer_id, 'stage', 'По заказу «' . $order->title . '» добавлен новый этап: ' . $stage->title);
        return back()->with('success', 'Этап добавлен');
    }

    public function start($id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $stage = OrderStage::findOrFail($id);
        $order = Order::where('id', $stage->order_id)->where('executor_id', auth()->id())->firstOrFail();
        $stage->status = 'in_progress';
        $stage->save();
        NotificationController::notify($order->customer_id, 'stage', 'Исполнитель приступил к этапу «' . $stage->title . '»');
        return back()->with('success', 'Этап переведён в работу');
    }

    public function updateDates(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $stage = OrderStage::findOrFail($id);
        $order = Order::where('id', $stage->order_id)->where('executor_id', auth()->id())->firstOrFail();
        $request->validate([
            'planned_end_date' => ['required', 'date'],
        ]);
        $stage->planned_end_date = $request->planned_end_date;
        $stage->save();
        NotificationController::notify($order->customer_id, 'stage', 'Изменены сроки этапа «' . $stage->title . '» (до ' . $stage->planned_end_date . ')');
        return back()->with('success', 'Срок этапа обновлён');
    }

    public function submit(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $stage = OrderStage::findOrFail($id);
        $order = Order::where('id', $stage->order_id)->where('executor_id', auth()->id())->firstOrFail();
        $request->validate([
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $name = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/stages'), $name);
                $img = new StageImage();
                $img->order_stage_id = $stage->id;
                $img->image_path = 'uploads/stages/' . $name;
                $img->save();
            }
        }
        $stage->status = 'on_review';
        $stage->revision_reason = null;
        $stage->save();
        NotificationController::notify($order->customer_id, 'stage', 'Этап «' . $stage->title . '» отправлен на проверку');
        return back()->with('success', 'Этап отправлен на проверку заказчику');
    }

    public function approve($id)
    {
        if (!auth()->check() || auth()->user()->role != 0 || auth()->user()->is_blocked) {
            abort(403);
        }
        $stage = OrderStage::findOrFail($id);
        $order = Order::where('id', $stage->order_id)->where('customer_id', auth()->id())->firstOrFail();
        $stage->status = 'completed';
        $stage->actual_end_date = now()->toDateString();
        $stage->save();
        NotificationController::notify($order->executor_id, 'stage', 'Заказчик подтвердил выполнение этапа «' . $stage->title . '»');
        return back()->with('success', 'Этап подтверждён');
    }

    public function reject(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 0 || auth()->user()->is_blocked) {
            abort(403);
        }
        $stage = OrderStage::findOrFail($id);
        $order = Order::where('id', $stage->order_id)->where('customer_id', auth()->id())->firstOrFail();
        $request->validate([
            'revision_reason' => ['required', 'string', 'max:255'],
        ]);
        $stage->status = 'revision';
        $stage->revision_reason = $request->revision_reason;
        $stage->save();
        NotificationController::notify($order->executor_id, 'stage', 'Этап «' . $stage->title . '» возвращён на доработку: ' . $stage->revision_reason);
        return back()->with('success', 'Этап возвращён на доработку');
    }
}
