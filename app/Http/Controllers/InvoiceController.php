<?php

namespace App\Http\Controllers;

use App\Models\ResellerInvoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Display a paginated, filterable list of reseller invoices.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');

        $invoices = ResellerInvoice::query()
            ->with('reseller:id,name,email,phone')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('reseller', fn ($rq) => $rq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status === 'paid', fn ($q) => $q->where('status', 'paid'))
            ->when($status === 'unpaid', fn ($q) => $q->where('status', 'unpaid'))
            ->when($status === 'overdue', fn ($q) => $q->where('status', 'unpaid')->whereNotNull('due_date')->whereDate('due_date', '<', today()))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totalUnpaidAmount = ResellerInvoice::where('status', 'unpaid')
            ->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as due')
            ->value('due');
        $totalPaidAmount = ResellerInvoice::sum('paid_amount');
        $overdueCount = ResellerInvoice::where('status', 'unpaid')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->count();

        return view('admin.invoices.index', compact(
            'invoices',
            'search',
            'status',
            'totalUnpaidAmount',
            'totalPaidAmount',
            'overdueCount'
        ));
    }

    /**
     * Display a printable invoice view.
     */
    public function show(ResellerInvoice $invoice): View
    {
        $invoice->load(['reseller:id,name,email,phone', 'coupons:id,code,status,expires_at,invoice_id']);

        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * Record a full or partial payment for an unpaid invoice.
     */
    public function markAsPaid(Request $request, ResellerInvoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'paid') {
            return back()->with('status', "Invoice {$invoice->invoice_number} is already paid.");
        }

        $dueAmount = $invoice->dueAmount();

        $validated = $request->validate([
            'pay_amount' => ['required', 'numeric', 'min:0.01', 'max:' . $dueAmount],
            'due_date' => ['nullable', 'date'],
        ]);

        $newPaid = min((float) $invoice->total_amount, (float) $invoice->paid_amount + (float) $validated['pay_amount']);
        $isFullyPaid = $newPaid >= (float) $invoice->total_amount;

        $invoice->update([
            'paid_amount' => $newPaid,
            'status' => $isFullyPaid ? 'paid' : 'unpaid',
            'paid_at' => $isFullyPaid ? now() : null,
            'due_date' => $isFullyPaid ? null : ($validated['due_date'] ?: $invoice->due_date),
        ]);

        $msg = $isFullyPaid
            ? "Invoice {$invoice->invoice_number} fully paid."
            : "Payment of " . number_format((float) $validated['pay_amount'], 2) . " recorded for {$invoice->invoice_number}.";

        return back()->with('status', $msg);
    }
}
