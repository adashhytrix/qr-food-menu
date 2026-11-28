<?php

namespace App\Console\Commands;


use App\Models\Subscription;
use Illuminate\Console\Command;

class ExpireSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';

    protected $description = 'Expire subscriptions whose end date has passed';

    public function handle(): int
    {
        $count = Subscription::whereIn('status', ['active', 'trial'])
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', now())
            ->update([
                'status' => 'expired',
                'updated_at' => now(),
            ]);

        $this->info("{$count} subscription(s) expired.");

        return self::SUCCESS;
    }
}

