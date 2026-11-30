<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['supplier_id', 'governorate', 'city', 'zone', 'radius_km', 'latitude', 'longitude'])]
class SupplierServiceArea extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'radius_km' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function distanceTo(float $latitude, float $longitude): float
    {
        $earthRadius = 6371;

        $fromLat = deg2rad((float) $this->latitude);
        $toLat = deg2rad($latitude);
        $deltaLat = $toLat - $fromLat;
        $deltaLng = deg2rad($longitude - (float) $this->longitude);

        $a = sin($deltaLat / 2) ** 2
            + cos($fromLat) * cos($toLat) * sin($deltaLng / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function covers(float $latitude, float $longitude): bool
    {
        if ($this->latitude === null || $this->longitude === null) {
            return false;
        }

        return $this->distanceTo($latitude, $longitude) <= (float) $this->radius_km;
    }

    /**
     * @return array<int, int>
     */
    public static function supplierIdsCovering(float $latitude, float $longitude): array
    {
        $maxRadius = (float) config('servicehub.search.max_radius_km', 50);
        $latitudeDelta = $maxRadius / 111;
        $longitudeDivisor = max(cos(deg2rad($latitude)), 0.01);
        $longitudeDelta = $maxRadius / (111 * $longitudeDivisor);

        return static::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [$latitude - $latitudeDelta, $latitude + $latitudeDelta])
            ->whereBetween('longitude', [$longitude - $longitudeDelta, $longitude + $longitudeDelta])
            ->with('supplier.supplierProfile')
            ->get()
            ->filter(fn (SupplierServiceArea $area): bool => $area->covers($latitude, $longitude)
                && $area->supplier?->isActiveAccount() === true
                && $area->supplier?->supplierProfile?->isPubliclyVisible() === true)
            ->pluck('supplier_id')
            ->unique()
            ->map(fn ($id): int => (int) $id)
            ->all();
    }
}
