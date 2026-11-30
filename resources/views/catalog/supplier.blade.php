<x-layout title="{{ $supplier->supplierProfile?->business_name ?? $supplier->name }} — ServiceHub">
    <x-supplier-profile :supplier="$supplier" :favorite-id="$favoriteId" />
</x-layout>
