<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Service;
use App\Models\SupplierProfile;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'pendingSuppliers' => SupplierProfile::query()
                ->with('user')
                ->where('verification_status', SupplierProfile::STATUS_PENDING)
                ->latest()
                ->get(),
            'pendingServices' => Service::query()
                ->with(['supplier', 'category'])
                ->where('status', Service::STATUS_PENDING)
                ->latest()
                ->get(),
            'openComplaints' => Complaint::query()
                ->with('client')
                ->open()
                ->latest()
                ->get(),
            'counts' => [
                'suppliers' => SupplierProfile::query()->where('verification_status', SupplierProfile::STATUS_APPROVED)->count(),
                'services' => Service::query()->approved()->count(),
                'complaints' => Complaint::query()->open()->count(),
            ],
        ]);
    }
}
