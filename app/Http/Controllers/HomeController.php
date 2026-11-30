<?php

namespace App\Http\Controllers;

use App\Jobs\SendOrderConfirmationJob;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the scratch card verification homepage.
     */
    public function index(): View
    {
        return view('homepage');
    }

    /**
     * Verify a scratch card coupon code via AJAX.
     */
    public function verifyCoupon(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits_between:8,12'],
        ]);

        $coupon = Coupon::where('code', $validated['code'])->first();

        if (! $coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'No coupon exists with this code.',
            ], 422);
        }

        if ($coupon->status === 'used') {
            return response()->json([
                'valid' => false,
                'message' => 'This coupon has already been used.',
            ], 422);
        }

        if ($coupon->status === 'expired' || ($coupon->expires_at && $coupon->expires_at->isPast())) {
            return response()->json([
                'valid' => false,
                'message' => 'This coupon has expired.',
            ], 422);
        }

        if ($coupon->status === 'inactive') {
            return response()->json([
                'valid' => false,
                'message' => 'This coupon is currently inactive.',
            ], 422);
        }

        return response()->json([
            'valid' => true,
            'code' => $coupon->code,
        ]);
    }

    /**
     * Claim a verified coupon and create an order via AJAX.
     */
    public function claimOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits_between:8,12'],
            'name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.\'-]+$/u'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'email' => ['required', 'email', 'max:255'],
        ], [
            'name.regex' => 'Name must contain letters only (no numbers).',
            'phone.regex' => 'Please enter a valid 11-digit Bangladeshi phone number (013-019).',
        ]);

        $order = DB::transaction(function () use ($validated) {
            $coupon = Coupon::where('code', $validated['code'])->lockForUpdate()->first();

            if (! $coupon || $coupon->status !== 'active' || ($coupon->expires_at && $coupon->expires_at->isPast())) {
                return null;
            }

            $order = Order::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'coupon_id' => $coupon->id,
                'coupon_code' => $coupon->code,
                'status' => 'processing',
            ]);

            $coupon->update(['status' => 'used']);

            return $order;
        });

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'This coupon is no longer valid or has already been used.',
            ], 422);
        }

        // Queue customer Email / SMS confirmation based on General Settings
        $sendEmail = (bool) Setting::getValue('notify_order_created_email', true);
        $sendSms = (bool) Setting::getValue('notify_order_created_sms', true);

        if ($sendEmail || $sendSms) {
            SendOrderConfirmationJob::dispatch($order, $sendEmail, $sendSms);
        }

        // Notify all Admins + assigned Reseller in their notification box
        $admins = User::where('role', 'admin')->get();
        $reseller = $order->coupon?->user;

        $recipients = $admins;
        if ($reseller && $reseller->role === 'reseller') {
            $recipients = $admins->push($reseller)->unique('id');
        }

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new NewOrderNotification($order));
        }

        $orderCode = 'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT);

        return response()->json([
            'success' => true,
            'order_code' => $orderCode,
            'message' => "Order {$orderCode} confirmed successfully!",
        ]);
    }
}
