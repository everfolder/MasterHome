<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderStage;
use App\Models\OrderStatusHistory;
use App\Models\Proposals;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
    }

    public function create(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 0 || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'description' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'end_date.after_or_equal' => 'Дата завершения не может быть раньше даты начала.',
            'budget_min.min' => 'Минимальный бюджет не может быть отрицательным.',
            'budget_max.gte' => 'Максимальный бюджет не может быть меньше минимального.',
        ]);

        $order = new Order();
        $order->title = $request->title;
        $order->category_id = $request->category_id;
        $order->subcategory_id = $request->subcategory_id;
        $order->description = $request->description;
        $order->city = $request->city;
        $order->address = $request->address;
        $order->start_date = $request->start_date;
        $order->end_date = $request->end_date;
        $order->budget_min = $request->budget_min;
        $order->budget_max = $request->budget_max;
        $order->status = 'Открыта';
        $order->customer_id = Auth::user()->id;
        $order->save();

        $history = new OrderStatusHistory();
        $history->order_id = $order->id;
        $history->user_id = Auth::user()->id;
        $history->old_status = null;
        $history->new_status = 'Открыта';
        $history->comment = 'Заявка создана заказчиком';
        $history->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $name = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/orders'), $name);
                $img = new \App\Models\OrderImage();
                $img->order_id = $order->id;
                $img->image_path = 'uploads/orders/' . $name;
                $img->save();
            }
        }

        return redirect()->back()->with('success', 'Заявка успешно подана! Скоро она будет рассмотрена');
    }

    public function store(Request $request)
    {
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $order = Order::findOrFail($id);
        $user = auth()->user();
        if ($user->role != 2 && $order->customer_id != $user->id && $order->executor_id != $user->id) {
            if ($user->role != 1 || !in_array($order->status, ['Открыта', 'Выбор исполнителя']) || $order->is_blocked) {
                abort(403);
            }
        }
        $acceptedProposal = Proposals::where('order_id', $order->id)->where('status', 'accepted')->first();
        return view('pages.orders.show', ['order' => $order, 'acceptedProposal' => $acceptedProposal]);
    }

    public function cancel($id)
    {
        if (!auth()->check() || auth()->user()->role != 0 || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::where('id', $id)->where('customer_id', auth()->id())->firstOrFail();
        if (!in_array($order->status, ['Открыта', 'Выбор исполнителя'])) {
            return back()->with('error', 'Отменить заказ в работе можно только через обращение в поддержку');
        }
        $old = $order->status;
        $order->status = 'Отменена';
        $order->save();

        $history = new OrderStatusHistory();
        $history->order_id = $order->id;
        $history->user_id = auth()->id();
        $history->old_status = $old;
        $history->new_status = 'Отменена';
        $history->comment = 'Отменена заказчиком';
        $history->save();
        return back()->with('success', 'Заявка отменена');
    }

    public function sendToReview($id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::where('id', $id)->where('executor_id', auth()->id())->firstOrFail();
        $stagesCount = OrderStage::where('order_id', $order->id)->count();
        $notCompletedCount = OrderStage::where('order_id', $order->id)->where('status', '!=', 'completed')->count();
        if ($stagesCount == 0 || $notCompletedCount > 0) {
            return back()->with('error', 'Должен быть создан хотя бы 1 этап и все этапы должны быть подтверждены');
        }
        $accepted = Proposals::where('order_id', $order->id)->where('status', 'accepted')->first();
        $stagesSum = OrderStage::where('order_id', $order->id)->sum('price');
        if ($accepted && $stagesSum != $accepted->price) {
            return back()->with('error', 'Общая стоимость этапов (' . $stagesSum . ' ₽) должна совпадать со стоимостью предложения (' . $accepted->price . ' ₽)');
        }
        $old = $order->status;
        $order->status = 'На проверке';
        $order->save();

        $history = new OrderStatusHistory();
        $history->order_id = $order->id;
        $history->user_id = auth()->id();
        $history->old_status = $old;
        $history->new_status = 'На проверке';
        $history->comment = 'Исполнитель отправил заказ на итоговую проверку';
        $history->save();
        NotificationController::notify($order->customer_id, 'order', 'Заказ «' . $order->title . '» отправлен на итоговую проверку');
        return back()->with('success', 'Заказ отправлен на проверку заказчику');
    }

    public function complete(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 0 || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::where('id', $id)->where('customer_id', auth()->id())->firstOrFail();
        $old = $order->status;
        if ($request->action == 'revision') {
            $request->validate(['reason' => ['required', 'string', 'max:255']]);
            $order->status = 'В работе';
            $order->save();
            $history = new OrderStatusHistory();
            $history->order_id = $order->id;
            $history->user_id = auth()->id();
            $history->old_status = $old;
            $history->new_status = 'В работе';
            $history->comment = 'Возвращено на доработку: ' . $request->reason;
            $history->save();
            NotificationController::notify($order->executor_id, 'order', 'Заказ «' . $order->title . '» возвращён на доработку: ' . $request->reason);
            return back()->with('success', 'Заказ возвращён на доработку');
        }
        $order->status = 'Завершена';
        $order->save();
        $history = new OrderStatusHistory();
        $history->order_id = $order->id;
        $history->user_id = auth()->id();
        $history->old_status = $old;
        $history->new_status = 'Завершена';
        $history->comment = 'Заказчик подтвердил завершение заказа';
        $history->save();
        NotificationController::notify($order->executor_id, 'order', 'Заказ «' . $order->title . '» завершён!');
        return back()->with('success', 'Заказ завершён! Теперь вы можете оставить отзыв');
    }

    public function edit(Order $order)
    {
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        if (auth()->user()->role != 2 && $order->customer_id != auth()->id()) {
            abort(403);
        }
        if (auth()->user()->role != 2 && !in_array($order->status, ['Открыта', 'Выбор исполнителя'])) {
            return back()->with('error', 'Редактировать заявку можно только до принятия предложения исполнителя');
        }
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],
        ], [
            'budget_min.min' => 'Минимальный бюджет не может быть отрицательным.',
            'budget_max.gte' => 'Максимальный бюджет не может быть меньше минимального.',
        ]);
        $order->title = $request->title;
        $order->description = $request->description;
        $order->city = $request->city;
        $order->address = $request->address;
        $order->budget_min = $request->budget_min;
        $order->budget_max = $request->budget_max;
        if (auth()->user()->role == 2 && $request->status) {
            $order->status = $request->status;
        }
        $order->save();
        return back()->with('success', 'Заявка обновлена');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        if (auth()->user()->role != 2 && $order->customer_id != auth()->id()) {
            abort(403);
        }
        if (auth()->user()->role != 2 && !in_array($order->status, ['Открыта', 'Выбор исполнителя'])) {
            return back()->with('error', 'Редактировать заявку можно только до принятия предложения исполнителя');
        }
        $order->proposals()->delete();
        $order->delete();
        return back()->with('success', 'Заявка удалена');
    }

    public function adminIndex(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $categories = Category::all();
        $customers = User::where('role', 0)->get();
        $query = Order::query();
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }
        $allOrders = $query->latest()->paginate(15)->withQueryString();
        return view('admin.orders', ['allOrders' => $allOrders, 'categories' => $categories, 'customers' => $customers]);
    }

    public function toggleBlock($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        $order->is_blocked = !$order->is_blocked;
        $order->save();
        return back()->with('success', $order->is_blocked ? 'Заявка заблокирована' : 'Заявка разблокирована');
    }
}
