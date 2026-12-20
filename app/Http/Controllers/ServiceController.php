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
        return view('pages.services', compact('services', 'categories', 'subcategories'));
    }
}
