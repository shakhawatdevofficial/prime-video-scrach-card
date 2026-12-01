<?php

namespace App\Console\Commands;

use App\Models\ResellerInvoice;
use App\Models\User;
use App\Notifications\ResellerInvoiceNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class CheckOverdueInvoicesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:check-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check unpaid reseller invoices whose due date has passed';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $overdueInvoices = ResellerInvoice::query()
            ->where('status', 'unpaid')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->get();

        if ($overdueInvoices->isEmpty()) {
            $this->info('No overdue invoices found.');

            return self::SUCCESS;
        }

        $admins = User::where('role', 'admin')->get();

        foreach ($overdueInvoices as $invoice) {
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new ResellerInvoiceNotification($invoice));
            }
        }

        $this->info("Checked {$overdueInvoices->count()} overdue invoice(s).");

        return self::SUCCESS;
    }
}
