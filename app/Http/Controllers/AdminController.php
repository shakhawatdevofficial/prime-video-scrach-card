<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard(): View
    {
        return view('admin.dashboard');
    }

    /**
     * Display the authenticated user's profile page.
     */
    public function profile(): View
    {
        return view('admin.profile');
    }

    /**
     * Update the authenticated user's profile information.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update($validated);

        return back()->with('status', 'Profile updated successfully.');
    }

    /**
     * Display the change password page.
     */
    public function changePassword(): View
    {
        return view('admin.change-password');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'Password changed successfully.');
    }

    /**
     * Display reseller coupon statistics.
     */
    public function statistics(): View
    {
        $resellers = User::query()
            ->where('role', 'reseller')
            ->select(['id', 'name', 'email', 'phone', 'is_active'])
            ->withCount([
                'coupons as total_coupons_count',
                'coupons as used_coupons_count' => fn ($q) => $q->where('status', 'used'),
                'coupons as unused_coupons_count' => fn ($q) => $q->where('status', '!=', 'used'),
            ])
            ->orderByDesc('total_coupons_count')
            ->get();

        return view('admin.statistics', compact('resellers'));
    }
}
