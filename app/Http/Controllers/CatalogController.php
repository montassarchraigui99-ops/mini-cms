<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchCatalogRequest;
use App\Models\Favorite;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use App\Models\SupplierServiceArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(SearchCatalogRequest $request): View
    {
        $filters = $request->validated();

        $query = Service::query()
            ->with(['category', 'supplier.supplierProfile'])
            ->approved()
            ->whereHas('supplier.supplierProfile', function (Builder $profileQuery): void {
                $profileQuery
                    ->where('verification_status', SupplierProfile::STATUS_APPROVED)
                    ->where('account_status', SupplierProfile::STATUS_ACTIVE);
            });

        if (filled($filters['q'] ?? null)) {
            $search = '%'.$filters['q'].'%';
            $query->where(fn (Builder $searchQuery) => $searchQuery
                ->whereLike('title', $search)
                ->orWhereLike('description', $search));
        }

        if (filled($filters['category'] ?? null)) {
            $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery
                ->where('slug', $filters['category'])
                ->where('is_active', true));
        }

        $locationSource = $this->applyLocationFilters($query, $filters);

        match ($filters['sort'] ?? 'recent') {
            'price' => $query->orderBy('price_amount'),
            'rating' => $query->orderByDesc(
                SupplierProfile::query()
                    ->select('rating_avg')
                    ->whereColumn('supplier_profiles.user_id', 'services.supplier_id')
                    ->limit(1)
            ),
            default => $query->latest(),
        };

        return view('catalog.index', [
            'services' => $query->paginate(9)->withQueryString(),
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
            'filters' => collect($filters)->except(['latitude', 'longitude'])->all(),
            'locationSource' => $locationSource,
        ]);
    }

    public function showService(string $slug): View
    {
        $service = Service::query()
            ->with([
                'category',
                'supplier.supplierProfile',
                'supplier.portfolioItems',
                'reviews' => fn ($query) => $query->published()->with('client'),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        abort_unless($service->isApproved() || $this->ownsService($service), 404);

        return view('catalog.service', [
            'service' => $service,
            'favoriteId' => auth()->check() && auth()->user()->isClient()
                ? Favorite::query()->where('client_id', auth()->id())->where('supplier_id', $service->supplier_id)->value('id')
                : null,
        ]);
    }

    public function showSupplier(User $supplier): View
    {
        abort_unless($supplier->isSupplier() && $supplier->canOperateAsSupplier(), 404);

        $supplier->load([
            'supplierProfile',
            'supplierCategories',
            'services' => fn ($query) => $query->approved()->with('category'),
            'portfolioItems',
            'reviews' => fn ($query) => $query->published()->with('client'),
        ]);

        return view('catalog.supplier', [
            'supplier' => $supplier,
            'favoriteId' => auth()->check() && auth()->user()->isClient()
                ? Favorite::query()->where('client_id', auth()->id())->where('supplier_id', $supplier->id)->value('id')
                : null,
        ]);
    }

    /**
     * @param  Builder<Service>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyLocationFilters(Builder $query, array $filters): string
    {
        $latitude = $filters['latitude'] ?? null;
        $longitude = $filters['longitude'] ?? null;

        if ($latitude !== null && $longitude !== null) {
            $supplierIds = SupplierServiceArea::supplierIdsCovering((float) $latitude, (float) $longitude);

            if ($supplierIds === []) {
                $query->whereRaw('1 = 0');

                return 'coordinates-no-match';
            }

            $query->whereIn('supplier_id', $supplierIds);

            return 'coordinates';
        }

        $governorate = $filters['gouvernorat'] ?? null;
        $city = $filters['ville'] ?? null;

        if ($governorate === null && $city === null) {
            return 'none';
        }

        $query->where(function (Builder $locationQuery) use ($governorate, $city): void {
            $locationQuery->whereHas('supplier.serviceAreas', function (Builder $areaQuery) use ($governorate, $city): void {
                if (filled($governorate)) {
                    $areaQuery->where('governorate', $governorate);
                }

                if (filled($city)) {
                    $areaQuery->where(fn (Builder $cityQuery) => $cityQuery
                        ->whereNull('city')
                        ->orWhere('city', $city));
                }
            })->orWhereHas('supplier', function (Builder $supplierQuery) use ($governorate, $city): void {
                if (filled($governorate)) {
                    $supplierQuery->where('governorate', $governorate);
                }

                if (filled($city)) {
                    $supplierQuery->where('city', $city);
                }
            });
        });

        return 'city';
    }

    private function ownsService(Service $service): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->id === $service->supplier_id || $user->isAdmin());
    }
}
