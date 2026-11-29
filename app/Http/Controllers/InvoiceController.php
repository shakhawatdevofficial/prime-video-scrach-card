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

        $totalUnpaidAmount = ResellerInvoice::where('status', 'unpaid')->sum('total_amount');
        $totalPaidAmount = ResellerInvoice::where('status', 'paid')->sum('total_amount');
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
     * Mark an unpaid invoice as paid.
     */
    public function markAsPaid(ResellerInvoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'paid') {
            return back()->with('status', "Invoice {$invoice->invoice_number} is already paid.");
        }

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('status', "Invoice {$invoice->invoice_number} marked as paid.");
    }
}
