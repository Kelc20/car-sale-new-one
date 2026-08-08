<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BrokerPackageRequest;

class CheckPackageExpiry extends Command
{
    protected $signature = 'packages:check-expiry';
    protected $description = 'Check and expire packages that have passed their expiry date';
    
    public function handle()
    {
        // Find approved packages that have expired
        $expired = BrokerPackageRequest::where('status', 'approved')
            ->where('expires_at', '<=', now())
            ->update(['status' => 'expired']);
            
        $this->info("Expired {$expired} packages.");
        
        return 0;
    }
}
