<?php

namespace App\Http\Controllers;

use App\Jobs\SendOrderConfirmationJob;
use App\Jobs\SendOrderStatusNotificationJob;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
            'phone' => ['required', 'digits:11'],
            'coupon_code' => ['required', 'digits_between:8,12'],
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

        $order = Order::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'coupon_id' => $coupon->id,
            'coupon_code' => $validated['coupon_code'],
            'status' => $validated['status'],
        ]);

        $coupon->update(['status' => 'used']);

        $sendEmail = (bool) Setting::getValue('notify_order_created_email', true);
        $sendSms = (bool) Setting::getValue('notify_order_created_sms', true);

        if ($sendEmail || $sendSms) {
            SendOrderConfirmationJob::dispatch($order, $sendEmail, $sendSms);
        }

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
     * Update the order status (e.g. delivered or cancelled) and queue Email/SMS notifications.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['processing', 'delivered', 'cancelled'])],
            'notify_mode' => ['nullable', Rule::in(['notify', 'anyway'])],
            'notify_email' => ['nullable', 'boolean'],
            'notify_sms' => ['nullable', 'boolean'],
        ]);

        $newStatus = $validated['status'];
        $order->update(['status' => $newStatus]);

        $statusLabel = ucfirst($newStatus);

        if (($validated['notify_mode'] ?? 'anyway') === 'notify') {
            $notifyEmail = $request->boolean('notify_email');
            $notifySms = $request->boolean('notify_sms');

            if ($notifyEmail || $notifySms) {
                SendOrderStatusNotificationJob::dispatch($order, $notifyEmail, $notifySms);

                return back()->with('status', "Order status updated to {$statusLabel}. Notification queued.");
            }
        }

        return back()->with('status', "Order status updated to {$statusLabel}.");
    }

    /**
     * Update an existing order.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'digits:11'],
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

    /**
     * Export orders with customer and reseller details to CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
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
            ->get();

        $filename = 'orders-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Order ID',
                'Customer Name',
                'Customer Email',
                'Customer Phone',
                'Coupon Code',
                'Reseller Name',
                'Reseller Email',
                'Reseller Phone',
                'Status',
            ]);

            foreach ($orders as $order) {
                $reseller = $order->coupon?->user;
                $sanitize = static fn (?string $val): string => ($val !== null && preg_match('/^[=+\-@\t\r]/', $val)) ? "'" . $val : (string) $val;

                fputcsv($handle, [
                    'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT),
                    $sanitize($order->name),
                    $sanitize($order->email),
                    $sanitize($order->phone),
                    $order->coupon_code,
                    $sanitize($reseller?->name),
                    $sanitize($reseller?->email),
                    $sanitize($reseller?->phone),
                    $order->status ?? 'processing',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
