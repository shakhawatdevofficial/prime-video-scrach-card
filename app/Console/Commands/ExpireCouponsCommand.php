<?php

namespace App\Console\Commands;

use App\Models\Coupon;
use Illuminate\Console\Command;

class ExpireCouponsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'coupons:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark coupons whose expiry date has passed as expired';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $updated = Coupon::query()
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<', today())
            ->whereIn('status', ['active', 'inactive'])
            ->update(['status' => 'expired']);

        $this->info("Marked {$updated} coupon(s) as expired.");

        return self::SUCCESS;
    }
}
