<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Notification;
use App\Models\Quote;
use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function client(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isClient(), 403);

        return view('dashboards.client', [
            'requests' => $user->sentRequests()
                ->with(['category', 'service', 'quotes.supplier.supplierProfile'])
                ->latest()
                ->take(5)
                ->get(),
            'pendingQuotes' => Quote::query()
                ->with(['request', 'supplier.supplierProfile'])
                ->whereHas('request', fn ($query) => $query->where('client_id', $user->id))
                ->pending()
                ->latest()
                ->get(),
            'favoritesCount' => Favorite::query()->where('client_id', $user->id)->count(),
            'unreadCount' => Notification::query()->where('user_id', $user->id)->unread()->count(),
        ]);
    }

    public function supplier(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isSupplier(), 403);

        $profile = SupplierProfile::query()->where('user_id', $user->id)->firstOrFail();

        return view('dashboards.supplier', [
            'profile' => $profile,
            'services' => $user->services()->with('category')->latest()->get(),
            'requests' => $user->receivedRequests()
                ->with(['client', 'service', 'quotes'])
                ->latest()
                ->take(5)
                ->get(),
            'invitations' => $user->quotes()->with('request.client')->pending()->latest()->get(),
            'unreadCount' => Notification::query()->where('user_id', $user->id)->unread()->count(),
        ]);
    }
}
