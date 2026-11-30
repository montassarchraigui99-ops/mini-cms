<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterClientRequest;
use App\Http\Requests\RegisterSupplierRequest;
use App\Models\ClientProfile;
use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use App\Models\SupplierServiceArea;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'categories' => ServiceCategory::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function storeClient(RegisterClientRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['first_name'].' '.$validated['last_name'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'governorate' => $validated['governorate'],
            'city' => $validated['city'],
            'password' => $validated['password'],
            'role' => User::ROLE_CLIENT,
            'account_status' => User::STATUS_ACTIVE,
            'gdpr_consent_at' => now(),
        ]);

        ClientProfile::query()->create([
            'user_id' => $user->id,
            'phone' => $user->phone,
            'governorate' => $user->governorate,
            'city' => $user->city,
            'notification_preferences' => ['email' => true],
        ]);

        Auth::login($user);

        return redirect()->route('client.dashboard')
            ->with('success', 'Votre compte client est créé. Bienvenue sur ServiceHub.');
    }

    public function storeSupplier(RegisterSupplierRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['first_name'].' '.$validated['last_name'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'governorate' => $validated['governorate'],
            'city' => $validated['city'],
            'password' => $validated['password'],
            'role' => User::ROLE_SUPPLIER,
            'account_status' => User::STATUS_ACTIVE,
            'gdpr_consent_at' => now(),
        ]);

        SupplierProfile::query()->create([
            'user_id' => $user->id,
            'business_name' => $validated['business_name'],
            'description' => $validated['description'],
            'phone' => $validated['phone'],
            'verification_status' => SupplierProfile::STATUS_PENDING,
            'account_status' => SupplierProfile::STATUS_ACTIVE,
            'is_verified' => false,
        ]);

        $user->supplierCategories()->sync($validated['category_ids']);

        foreach ($validated['category_ids'] as $categoryId) {
            SupplierServiceArea::query()->create([
                'supplier_id' => $user->id,
                'governorate' => $validated['governorate'],
                'city' => $validated['city'],
                'zone' => $validated['zone'] ?? null,
                'radius_km' => $validated['radius_km'],
            ]);
        }

        Auth::login($user);

        return redirect()->route('supplier.dashboard')
            ->with('success', 'Votre candidature est enregistrée. Un administrateur doit la valider avant toute publication.');
    }
}
