<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        if (auth()->user()->role != 2 && $order->customer_id != auth()->id()) {
            abort(403);
        }
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'budget_min' => ['required', 'numeric', 'min:0'],
            'budget_max' => ['required', 'numeric', 'gte:budget_min'],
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
        return view('admin.orders', compact('allOrders', 'categories', 'customers'));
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
