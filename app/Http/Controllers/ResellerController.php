<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResellerController extends Controller
{
    /**
     * Display the reseller dashboard.
     */
    public function dashboard(Request $request): View
    {
        $userId = $request->user()->id;

        $totalCoupons = Coupon::where('user_id', $userId)->count();
        $activeCoupons = Coupon::where('user_id', $userId)->where('status', 'active')->count();
        $usedCoupons = Coupon::where('user_id', $userId)->where('status', 'used')->count();
        $expiredCoupons = Coupon::where('user_id', $userId)->where('status', 'expired')->count();
        $inactiveCoupons = Coupon::where('user_id', $userId)->where('status', 'inactive')->count();

        $chartLabels = [];
        $chartOrders = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('M d');
            $chartOrders[] = Order::whereHas('coupon', fn ($q) => $q->where('user_id', $userId))
                ->whereDate('created_at', $date->toDateString())
                ->count();
        }

        $recentOrders = Order::query()
            ->whereHas('coupon', fn ($q) => $q->where('user_id', $userId))
            ->latest('id')
            ->take(5)
            ->get();

        return view('reseller.dashboard', compact(
            'totalCoupons',
            'activeCoupons',
            'usedCoupons',
            'expiredCoupons',
            'inactiveCoupons',
            'chartLabels',
            'chartOrders',
            'recentOrders'
        ));
    }

    /**
     * Display coupons assigned to the authenticated reseller.
     */
    public function coupons(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');

        $coupons = Coupon::query()
            ->where('user_id', $request->user()->id)
            ->when($search !== '', fn ($q) => $q->where('code', 'like', "%{$search}%"))
            ->when(in_array($status, ['active', 'inactive', 'used', 'expired'], true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->cursorPaginate(10)
            ->withQueryString();

        return view('reseller.coupons', compact('coupons', 'search', 'status'));
    }

    /**
     * Display orders placed using this reseller's coupons.
     */
    public function orders(Request $request): View
    {
        $orders = Order::query()
            ->whereHas('coupon', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest('id')
            ->paginate(10);

        return view('reseller.orders', compact('orders'));
    }

    /**
     * Display the reseller's profile page.
     */
    public function profile(): View
    {
        return view('reseller.profile');
    }

    /**
     * Update the reseller's profile information.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'digits:11'],
        ]);

        $user->update($validated);

        return back()->with('status', 'Profile updated successfully.');
    }

    /**
     * Display the reseller's change password page.
     */
    public function changePassword(): View
    {
        return view('reseller.change-password');
    }

    /**
     * Update the reseller's password.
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
}
