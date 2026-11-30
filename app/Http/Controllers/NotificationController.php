<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('notifications.index', [
            'notifications' => $user->notifications()->latest()->get(),
        ]);
    }

    public function update(Notification $notification): RedirectResponse
    {
        $this->authorize('update', $notification);
        $notification->update(['read_at' => now()]);

        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAll(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        Notification::query()
            ->where('user_id', $user->id)
            ->unread()
            ->update(['read_at' => now()]);

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
