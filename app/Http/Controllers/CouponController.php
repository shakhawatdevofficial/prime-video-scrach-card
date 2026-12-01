<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\ResellerInvoice;
use App\Models\User;
use App\Notifications\ResellerInvoiceNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CouponController extends Controller
{
    /**
     * Display a paginated, searchable list of coupons.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');
        $resellerId = $request->query('reseller_id', '');

        $coupons = Coupon::query()
            ->with('user:id,name,role')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('code', 'like', "%{$search}%");
            })
            ->when(in_array($status, ['active', 'inactive', 'used', 'expired'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($resellerId !== '' && is_numeric($resellerId), function ($query) use ($resellerId) {
                $query->where('user_id', (int) $resellerId);
            })
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        $users = User::query()
            ->select(['id', 'name', 'role'])
            ->orderBy('name')
            ->get();

        return view('admin.coupons.index', compact('coupons', 'users', 'search', 'status', 'resellerId'));
    }

    /**
     * Store a newly created coupon.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits_between:8,12', 'unique:coupons,code'],
            'expires_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive', 'used', 'expired'])],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        Coupon::create($validated);

        return redirect()->route('admin.coupons.index')->with('status', 'Coupon created successfully.');
    }

    /**
     * Update an existing coupon.
     */
    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits_between:8,12', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'expires_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive', 'used', 'expired'])],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $coupon->update($validated);

        return redirect()->route('admin.coupons.index')->with('status', 'Coupon updated successfully.');
    }

    /**
     * Generate multiple unique 11-digit coupons in bulk.
     */
    public function bulkStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:500'],
            'code_length' => ['required', 'integer', 'min:8', 'max:12'],
            'expires_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive', 'used', 'expired'])],
            'user_id' => ['required', 'exists:users,id'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['nullable', Rule::in(['paid', 'unpaid'])],
            'credit_days' => ['nullable', 'integer', 'min:0', 'max:255'],
        ]);

        $amount = (int) $validated['amount'];
        $now = now();
        $assignedUser = User::find($validated['user_id']);

        DB::transaction(function () use ($amount, $validated, $now, $assignedUser) {
            $invoiceId = null;

            if ($assignedUser && $assignedUser->role === 'reseller') {
                $totalAmount = (float) ($validated['total_amount'] ?? 0);
                $paymentStatus = $validated['payment_status'] ?? 'unpaid';
                $paidAmount = $paymentStatus === 'paid'
                    ? $totalAmount
                    : min($totalAmount, (float) ($validated['paid_amount'] ?? 0));

                if ($totalAmount > 0 && $paidAmount >= $totalAmount) {
                    $paymentStatus = 'paid';
                }

                $creditDays = $paymentStatus === 'paid' ? 0 : (int) ($validated['credit_days'] ?? 15);
                $dueDate = $paymentStatus === 'paid' ? null : $now->copy()->addDays($creditDays)->toDateString();

                $nextId = (ResellerInvoice::max('id') ?? 0) + 1001;
                $invoice = ResellerInvoice::create([
                    'invoice_number' => 'INV-' . $nextId,
                    'reseller_id' => $assignedUser->id,
                    'coupon_quantity' => $amount,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'credit_days' => $creditDays,
                    'due_date' => $dueDate,
                    'status' => $paymentStatus,
                    'paid_at' => $paymentStatus === 'paid' ? $now : null,
                ]);
                $invoiceId = $invoice->id;
            }

            $records = [];
            $generated = [];
            $codeLength = (int) $validated['code_length'];
            $maxNum = (int) str_repeat('9', $codeLength);

            while (count($records) < $amount) {
                $code = str_pad((string) random_int(0, $maxNum), $codeLength, '0', STR_PAD_LEFT);

                if (isset($generated[$code]) || Coupon::where('code', $code)->exists()) {
                    continue;
                }

                $generated[$code] = true;
                $records[] = [
                    'code' => $code,
                    'expires_at' => $validated['expires_at'] ?? null,
                    'status' => $validated['status'],
                    'user_id' => $validated['user_id'],
                    'invoice_id' => $invoiceId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            Coupon::insert($records);

            if (isset($invoice) && $assignedUser) {
                $assignedUser->notify(new ResellerInvoiceNotification($invoice));
            }
        });

        return redirect()->route('admin.coupons.index')->with('status', "{$amount} coupons generated successfully.");
    }

    /**
     * Delete a coupon.
     */
    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('status', 'Coupon deleted successfully.');
    }

    /**
     * Delete multiple selected coupons in bulk.
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:coupons,id'],
        ]);

        $count = Coupon::whereIn('id', $validated['ids'])->delete();

        return redirect()->route('admin.coupons.index')->with('status', "{$count} coupons deleted successfully.");
    }

    /**
     * Update the status of multiple selected coupons in bulk.
     */
    public function bulkStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:coupons,id'],
            'status' => ['required', Rule::in(['active', 'inactive', 'used', 'expired'])],
        ]);

        $count = Coupon::whereIn('id', $validated['ids'])->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.coupons.index')->with('status', "{$count} coupons updated to " . ucfirst($validated['status']) . '.');
    }

    /**
     * Export coupons to a CSV file.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');

        $coupons = Coupon::query()
            ->with('user:id,name,role')
            ->when($search !== '', fn ($q) => $q->where('code', 'like', "%{$search}%"))
            ->when(in_array($status, ['active', 'inactive', 'used', 'expired'], true), fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->get();

        $filename = 'coupons-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($coupons) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Coupon Code', 'Status', 'Expiry Date', 'Assigned User']);

            foreach ($coupons as $coupon) {
                $assignedUser = $coupon->user
                    ? "{$coupon->user->name} ({$coupon->user->role})"
                    : 'Unassigned';

                if (preg_match('/^[=+\-@\t\r]/', $assignedUser)) {
                    $assignedUser = "'" . $assignedUser;
                }

                fputcsv($handle, [
                    $coupon->code,
                    $coupon->status,
                    $coupon->expires_at?->format('Y-m-d') ?? '',
                    $assignedUser,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
