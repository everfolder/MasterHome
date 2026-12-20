<?php

namespace App\Http\Controllers;

use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
        ]);
        $sub = new Subcategory();
        $sub->category_id = $request->category_id;
        $sub->title = $request->title;
        $sub->save();
        return back()->with('success', 'Подкатегория добавлена');
    }

    public function toggle($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $sub = Subcategory::findOrFail($id);
        $sub->is_active = !$sub->is_active;
        $sub->save();
        return back()->with('success', 'Статус подкатегории обновлён');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $sub = Subcategory::findOrFail($id);
        if ($sub->services()->count() > 0 || $sub->orders()->count() > 0) {
            $sub->is_active = false;
            $sub->save();
            return back()->with('success', 'Есть связанные записи, подкатегория деактивирована');
        }
        $sub->delete();
        return back()->with('success', 'Подкатегория удалена');
    }
}
