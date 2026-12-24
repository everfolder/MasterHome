<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function adminIndex()
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $categories = Category::all();
        $subcategories = Subcategory::all();
        return view('admin.categories', ['categories' => $categories, 'subcategories' => $subcategories]);
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $category = new Category();
        $category->title = $request->title;
        $category->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/categories'), $name);
            $category->image_path = 'uploads/categories/' . $name;
        }
        $category->save();
        return back()->with('success', 'Категория добавлена');
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $category = Category::findOrFail($id);
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $category->title = $request->title;
        $category->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/categories'), $name);
            $category->image_path = 'uploads/categories/' . $name;
        }
        $category->save();
        return back()->with('success', 'Категория обновлена');
    }

    public function toggle($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $category = Category::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();
        return back()->with('success', 'Статус категории обновлён');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $category = Category::findOrFail($id);
        if ($category->subcategories()->count() > 0 || $category->orders()->count() > 0) {
            $category->is_active = false;
            $category->save();
            return back()->with('success', 'Есть связанные записи, категория деактивирована');
        }
        $category->delete();
        return back()->with('success', 'Категория удалена');
    }
}
