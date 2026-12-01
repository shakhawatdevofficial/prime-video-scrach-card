<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\ResellerInvoice;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with dynamic stats and charts.
     */
    public function dashboard(): View
    {
        $totalCoupons = Coupon::count();
        $activeCoupons = Coupon::where('status', 'active')->count();
        $usedCoupons = Coupon::where('status', 'used')->count();
        $expiredCoupons = Coupon::where('status', 'expired')->count();
        $inactiveCoupons = Coupon::where('status', 'inactive')->count();

        $totalOrders = Order::count();
        $processingOrders = Order::where('status', 'processing')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $totalResellers = User::where('role', 'reseller')->count();
        $activeResellers = User::where('role', 'reseller')->where('is_active', true)->count();

        // Last 7 days orders trend
        $chartLabels = [];
        $chartOrders = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('M d');
            $chartOrders[] = Order::whereDate('created_at', $date->toDateString())->count();
        }

        $recentOrders = Order::query()
            ->with('coupon.user:id,name')
            ->latest('id')
            ->take(5)
            ->get();

        $topResellers = User::query()
            ->where('role', 'reseller')
            ->select(['id', 'name', 'email'])
            ->withCount([
                'coupons as total_coupons_count',
                'coupons as used_coupons_count' => fn ($q) => $q->where('status', 'used'),
            ])
            ->orderByDesc('total_coupons_count')
            ->take(5)
            ->get();

        $overdueInvoices = ResellerInvoice::query()
            ->with('reseller:id,name,phone')
            ->where('status', 'unpaid')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->orderBy('due_date')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalCoupons',
            'activeCoupons',
            'usedCoupons',
            'expiredCoupons',
            'inactiveCoupons',
            'totalOrders',
            'processingOrders',
            'deliveredOrders',
            'cancelledOrders',
            'totalResellers',
            'activeResellers',
            'chartLabels',
            'chartOrders',
            'recentOrders',
            'topResellers',
            'overdueInvoices'
        ));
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
            'phone' => ['nullable', 'digits:11'],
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

    /**
     * Display cPanel deployment & cron job documentation.
     */
    public function docs(): View
    {
        return view('admin.docs');
    }
}
