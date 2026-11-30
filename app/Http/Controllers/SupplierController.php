<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePortfolioItemRequest;
use App\Http\Requests\StoreServiceAreaRequest;
use App\Http\Requests\StoreSupplierProfileRequest;
use App\Models\Favorite;
use App\Models\PortfolioItem;
use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use App\Models\SupplierServiceArea;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function show(User $supplier): View
    {
        abort_unless($supplier->isSupplier() && $supplier->canOperateAsSupplier(), 404);

        $supplier->load([
            'supplierProfile',
            'services' => fn ($query) => $query->approved()->with('category'),
            'reviews' => fn ($query) => $query->published()->with('client'),
            'portfolioItems',
        ]);

        return view('suppliers.show', [
            'supplier' => $supplier,
            'favoriteId' => auth()->check() && auth()->user()->isClient()
                ? Favorite::query()->where('client_id', auth()->id())->where('supplier_id', $supplier->id)->value('id')
                : null,
        ]);
    }

    public function edit(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isSupplier(), 403);

        $user->load(['supplierProfile', 'supplierCategories', 'serviceAreas', 'portfolioItems']);

        return view('suppliers.edit', [
            'user' => $user,
            'profile' => $user->supplierProfile,
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreSupplierProfileRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $profile = SupplierProfile::query()->where('user_id', $user->id)->firstOrFail();

        $this->authorize('update', $profile);

        $validated = $request->validated();

        $profile->update([
            'business_name' => $validated['business_name'],
            'description' => $validated['description'],
            'phone' => $validated['phone'],
        ]);

        $user->supplierCategories()->sync($validated['category_ids']);

        $area = SupplierServiceArea::query()->where('supplier_id', $user->id)->first();

        $areaData = [
            'governorate' => $user->governorate,
            'city' => $user->city,
            'zone' => $validated['zone'] ?? null,
            'radius_km' => $validated['radius_km'],
        ];

        if ($area === null) {
            SupplierServiceArea::query()->create(['supplier_id' => $user->id] + $areaData);
        } else {
            $area->update($areaData);
        }

        return back()->with('success', 'Votre profil fournisseur a été mis à jour.');
    }

    public function storeArea(StoreServiceAreaRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user->isSupplier() && $user->canOperateAsSupplier(), 403);

        SupplierServiceArea::query()->create([
            'supplier_id' => $user->id,
        ] + $request->validated());

        return back()->with('success', 'Une zone d’intervention a été ajoutée.');
    }

    public function destroyArea(SupplierServiceArea $area): RedirectResponse
    {
        abort_unless($area->supplier_id === auth()->id(), 403);
        $area->delete();

        return back()->with('success', 'La zone d’intervention a été supprimée.');
    }

    public function storePortfolio(StorePortfolioItemRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_unless($user->isSupplier() && $user->canOperateAsSupplier(), 403);

        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portfolio', 'public');
        }

        PortfolioItem::query()->create(['supplier_id' => $user->id] + $data);

        return back()->with('success', 'La réalisation a été ajoutée.');
    }

    public function destroyPortfolio(PortfolioItem $item): RedirectResponse
    {
        abort_unless($item->supplier_id === auth()->id(), 403);

        if ($item->image_path !== null) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return back()->with('success', 'La réalisation a été supprimée.');
    }
}
