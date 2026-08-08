<?php

namespace App\Console\Commands;

use App\Models\VehicleAd;
use App\Models\Payment;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CheckExpiredAds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ads:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired ads and update their status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired ads...');
        
        // Find all approved ads that have passed their end date
        $expiredAds = VehicleAd::where('status', 'approved')
            ->where('end_date', '<', now())
            ->whereNotNull('end_date')
            ->get();
        
        $count = 0;
        foreach ($expiredAds as $ad) {
            // Change status to expired
            $ad->status = 'expired';
            $ad->save();
            
            // Also update any associated active payments if needed
            $payment = Payment::where('vehicle_ad_id', $ad->id)
                ->where('status', 'approved')
                ->where('is_active', 1)
                ->first();
                
            if ($payment) {
                $payment->is_active = 0;
                $payment->save();
            }
            
            // Log the expiration
            \Log::info('Ad expired automatically', [
                'ad_id' => $ad->id,
                'title' => $ad->make . ' ' . $ad->model,
                'end_date' => $ad->end_date,
                'user_id' => $ad->user_id
            ]);
            
            $count++;
        }
        
        $this->info("Found and expired {$count} ads.");
        
        return Command::SUCCESS;
    }
}