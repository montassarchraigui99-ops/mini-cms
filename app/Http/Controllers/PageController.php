<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'servicesCount' => Service::query()->approved()->count(),
            'suppliersCount' => SupplierProfile::query()
                ->where('verification_status', SupplierProfile::STATUS_APPROVED)
                ->where('account_status', SupplierProfile::STATUS_ACTIVE)
                ->count(),
            'categoriesCount' => ServiceCategory::query()->active()->count(),
            'reviewsCount' => Review::query()->published()->count(),
            'categories' => ServiceCategory::query()
                ->active()
                ->withCount(['services' => fn ($query) => $query->approved()])
                ->orderBy('name')
                ->get(),
            'featuredServices' => Service::query()
                ->with(['category', 'supplier.supplierProfile'])
                ->approved()
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    public function about(): View
    {
        return view('about');
    }
}
