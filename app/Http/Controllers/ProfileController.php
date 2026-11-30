<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\DeleteAccountRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $user->loadMissing(['clientProfile', 'supplierProfile']);

        return view('profile.edit', ['user' => $user]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->update($request->validated());
        $user->loadMissing('clientProfile');

        if ($user->clientProfile !== null) {
            $user->clientProfile->update([
                'phone' => $user->phone,
                'governorate' => $user->governorate,
                'city' => $user->city,
            ]);
        }

        return back()->with('success', 'Votre profil a été mis à jour.');
    }

    public function password(ChangePasswordRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->update([
            'password' => $request->validated('password'),
        ]);

        return back()->with('success', 'Votre mot de passe a été modifié.');
    }

    public function export(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $user->loadMissing(['clientProfile', 'supplierProfile']);

        return response()->json([
            'identity' => $user->only(['name', 'first_name', 'last_name', 'email', 'phone', 'governorate', 'city', 'role', 'created_at']),
            'client_profile' => $user->clientProfile?->only(['phone', 'governorate', 'city', 'notification_preferences']),
            'supplier_profile' => $user->supplierProfile?->only(['business_name', 'description', 'phone', 'verification_status', 'account_status']),
            'requests' => $user->sentRequests()->get(['id', 'title', 'status', 'created_at']),
            'reviews' => $user->writtenReviews()->get(['id', 'rating', 'comment', 'created_at']),
        ]);
    }

    public function destroy(DeleteAccountRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Votre compte et vos données ont été supprimés.');
    }
}
