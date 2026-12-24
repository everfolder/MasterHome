<?php

namespace App\Http\Controllers;

use App\Models\ExecutorService;
use Illuminate\Http\Request;

class ExecutorServiceController extends Controller
{
    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'min_price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $es = new ExecutorService();
        $es->user_id = auth()->id();
        $es->service_id = $request->service_id;
        $es->min_price = $request->min_price;
        $es->unit = $request->unit;
        $es->description = $request->description;
        $file = $request->file('image');
        $name = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/services'), $name);
        $es->image_path = 'uploads/services/' . $name;
        $es->save();
        return back()->with('success', 'Услуга добавлена');
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $es = ExecutorService::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'min_price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $es->service_id = $request->service_id;
        $es->min_price = $request->min_price;
        $es->unit = $request->unit;
        $es->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/services'), $name);
            $es->image_path = 'uploads/services/' . $name;
        }
        $es->save();
        return back()->with('success', 'Услуга обновлена');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $es = ExecutorService::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $es->delete();
        return back()->with('success', 'Услуга удалена');
    }
}
