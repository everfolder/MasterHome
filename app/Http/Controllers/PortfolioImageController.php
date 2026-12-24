<?php

namespace App\Http\Controllers;

use App\Models\ExecutorProfile;
use App\Models\PortfolioImage;
use Illuminate\Http\Request;

class PortfolioImageController extends Controller
{
    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $profile = ExecutorProfile::where('user_id', auth()->id())->firstOrFail();
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $file = $request->file('image');
        $name = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/portfolio'), $name);

        $img = new PortfolioImage();
        $img->executor_profile_id = $profile->id;
        $img->image_path = 'uploads/portfolio/' . $name;
        $img->save();

        return back()->with('success', 'Фотография добавлена в портфолио');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 1 || auth()->user()->is_blocked) {
            abort(403);
        }
        $profile = ExecutorProfile::where('user_id', auth()->id())->firstOrFail();
        $img = PortfolioImage::where('id', $id)->where('executor_profile_id', $profile->id)->firstOrFail();
        $fullPath = public_path($img->image_path);
        if ($img->image_path && file_exists($fullPath)) {
            @unlink($fullPath);
        }
        $img->delete();

        return back()->with('success', 'Фотография удалена из портфолио');
    }
}
