<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isClient(), 403);

        return view('favorites.index', [
            'favorites' => Favorite::query()
                ->with('supplier.supplierProfile')
                ->where('client_id', $user->id)
                ->latest()
                ->get(),
        ]);
    }

    public function store(User $supplier): RedirectResponse
    {
        $this->authorize('create', Favorite::class);

        abort_unless($supplier->isSupplier() && $supplier->canOperateAsSupplier(), 404);

        Favorite::query()->firstOrCreate([
            'client_id' => Auth::id(),
            'supplier_id' => $supplier->id,
        ]);

        return back()->with('success', 'Le fournisseur a été ajouté à vos favoris.');
    }

    public function destroy(Favorite $favori): RedirectResponse
    {
        $this->authorize('delete', $favori);
        $favori->delete();

        return back()->with('success', 'Le fournisseur a été retiré de vos favoris.');
    }
}
