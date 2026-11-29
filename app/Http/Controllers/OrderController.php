<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a paginated, searchable list of orders.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $orders = Order::query()
            ->with('coupon.user:id,name,email,phone,role')
            ->when($search !== '', function ($query) use ($search) {
                $cleanId = preg_replace('/^ORD-0*/i', '', $search);
                $query->where(function ($q) use ($search, $cleanId) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('coupon_code', 'like', "%{$search}%");

                    if (is_numeric($cleanId) && $cleanId !== '') {
                        $q->orWhere('id', (int) $cleanId);
                    }
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $coupons = Coupon::query()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', today());
            })
            ->select(['id', 'code', 'status'])
            ->orderByDesc('id')
            ->get();

        return view('admin.orders.index', compact('orders', 'coupons', 'search'));
    }

    /**
     * Store a newly created custom order.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'coupon_code' => ['required', 'digits:11'],
            'status' => ['required', Rule::in(['processing', 'delivered', 'cancelled'])],
        ]);

        $coupon = Coupon::where('code', $validated['coupon_code'])->first();

        if (! $coupon) {
            return back()->withInput()->withErrors(['coupon_code' => 'No coupon exists with this code.']);
        }

        if ($coupon->status === 'used') {
            return back()->withInput()->withErrors(['coupon_code' => 'Coupon already used.']);
        }

        if ($coupon->status === 'expired' || ($coupon->expires_at && $coupon->expires_at->isPast())) {
            return back()->withInput()->withErrors(['coupon_code' => 'Coupon has expired.']);
        }

        if ($coupon->status === 'inactive') {
            return back()->withInput()->withErrors(['coupon_code' => 'Coupon is inactive.']);
        }

        Order::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'coupon_id' => $coupon->id,
            'coupon_code' => $validated['coupon_code'],
            'status' => $validated['status'],
        ]);

        $coupon->update(['status' => 'used']);

        return redirect()->route('admin.orders.index')->with('status', 'Order created successfully.');
    }

    /**
     * Display the specified order details.
     */
    public function show(Order $order): View
    {
        $order->load('coupon.user:id,name,email,phone,role');

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update the order status (e.g. delivered or cancelled).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['processing', 'delivered', 'cancelled'])],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('status', 'Order status updated to ' . ucfirst($validated['status']) . '.');
    }

    /**
     * Update an existing order.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'coupon_code' => ['required', 'digits:11', 'exists:coupons,code'],
            'status' => ['required', Rule::in(['processing', 'delivered', 'cancelled'])],
        ]);

        $coupon = Coupon::where('code', $validated['coupon_code'])->first();

        $order->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'coupon_id' => $coupon->id,
            'coupon_code' => $validated['coupon_code'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.orders.index')->with('status', 'Order updated successfully.');
    }

    /**
     * Delete an order.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('status', 'Order deleted successfully.');
    }
}
