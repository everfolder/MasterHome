<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ExecutorProfile;
use App\Models\ExecutorService;
use App\Models\Service;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $subcategories = Subcategory::where('is_active', true)->get();

        $approvedUserIds = ExecutorProfile::where('moderation_status', 'approved')->pluck('user_id');
        $activeUserIds = User::where('is_blocked', false)->whereIn('id', $approvedUserIds)->pluck('id');

        $query = ExecutorService::whereIn('user_id', $activeUserIds);

        if ($request->q) {
            $serviceIds = Service::where('title', 'like', '%' . $request->q . '%')->pluck('id');
            $query->where(function ($q) use ($request, $serviceIds) {
                $q->where('description', 'like', '%' . $request->q . '%')
                    ->orWhereIn('service_id', $serviceIds);
            });
        }
        if ($request->category_id) {
            $subIds = Subcategory::where('category_id', $request->category_id)->pluck('id');
            $serviceIds = Service::whereIn('subcategory_id', $subIds)->pluck('id');
            $query->whereIn('service_id', $serviceIds);
        }
        if ($request->subcategory_id) {
            $serviceIds = Service::where('subcategory_id', $request->subcategory_id)->pluck('id');
            $query->whereIn('service_id', $serviceIds);
        }
        if ($request->city) {
            $cityUserIds = ExecutorProfile::where('city', 'like', '%' . $request->city . '%')->pluck('user_id');
            $query->whereIn('user_id', $cityUserIds);
        }
        if ($request->price_min) {
            $query->where('min_price', '>=', $request->price_min);
        }
        if ($request->price_max) {
            $query->where('min_price', '<=', $request->price_max);
        }

        $services = $query->paginate(9)->withQueryString();
        return view('pages.services', ['services' => $services, 'categories' => $categories, 'subcategories' => $subcategories]);
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        $approvedUserIds = ExecutorProfile::where('moderation_status', 'approved')->pluck('user_id');
        $activeUserIds = User::where('is_blocked', false)->whereIn('id', $approvedUserIds)->pluck('id');
        $offers = ExecutorService::where('service_id', $service->id)->whereIn('user_id', $activeUserIds)->get();
        return view('pages.service_show', ['service' => $service, 'offers' => $offers]);
    }

    public function adminIndex()
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $services = Service::all();
        $subcategories = Subcategory::where('is_active', true)->get();
        return view('admin.services', ['services' => $services, 'subcategories' => $subcategories]);
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $request->validate([
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);
        $service = new Service();
        $service->subcategory_id = $request->subcategory_id;
        $service->title = $request->title;
        $service->description = $request->description;
        $service->save();
        return back()->with('success', 'Вид услуги добавлен');
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $service = Service::findOrFail($id);
        $request->validate([
            'subcategory_id' => ['required', 'exists:subcategories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);
        $service->subcategory_id = $request->subcategory_id;
        $service->title = $request->title;
        $service->description = $request->description;
        $service->save();
        return back()->with('success', 'Вид услуги обновлён');
    }

    public function toggle($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $service = Service::findOrFail($id);
        $service->is_active = !$service->is_active;
        $service->save();
        return back()->with('success', 'Статус услуги обновлён');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $service = Service::findOrFail($id);
        if ($service->executorServices()->count() > 0) {
            $service->is_active = false;
            $service->save();
            return back()->with('success', 'Услуга используется исполнителями, она деактивирована');
        }
        $service->delete();
        return back()->with('success', 'Вид услуги удалён');
    }
}
