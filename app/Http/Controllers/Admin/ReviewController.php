<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews.index', [
            'reviews' => Review::query()
                ->with(['client', 'supplier.supplierProfile', 'request'])
                ->latest()
                ->get(),
        ]);
    }

    public function hide(Review $avis): RedirectResponse
    {
        $this->authorize('hide', $avis);

        $avis->update([
            'moderation_status' => Review::STATUS_HIDDEN,
            'moderated_by' => Auth::id(),
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'L’avis a été masqué.');
    }
}
