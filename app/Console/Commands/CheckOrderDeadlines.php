<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckOrderDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-order-deadlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check orders in progress and notify Mitra if approaching or past deadline';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orders = \App\Models\Order::with('layanan', 'mitra')->where('status', 'diproses')->get();
        $now = now();

        foreach ($orders as $order) {
            if (!$order->mitra) continue;

            $estimasiHari = $order->layanan->estimasi_hari ?? 3;
            $deadline = $order->created_at->addDays($estimasiHari);
            
            // Check if passed
            if ($now->greaterThanOrEqualTo($deadline)) {
                $notified = $order->mitra->notifications()
                    ->where('type', \App\Notifications\OrderDeadlineNotification::class)
                    ->where('data->order_id', $order->id)
                    ->where('data->status', 'passed')
                    ->exists();
                
                if (!$notified) {
                    $order->mitra->notify(new \App\Notifications\OrderDeadlineNotification($order, 'passed'));
                }
            } 
            // Check if approaching (within 24 hours)
            elseif ($now->diffInHours($deadline, false) <= 24 && $now->diffInHours($deadline, false) > 0) {
                $notified = $order->mitra->notifications()
                    ->where('type', \App\Notifications\OrderDeadlineNotification::class)
                    ->where('data->order_id', $order->id)
                    ->where('data->status', 'approaching')
                    ->exists();
                    
                if (!$notified) {
                    $order->mitra->notify(new \App\Notifications\OrderDeadlineNotification($order, 'approaching'));
                }
            }
        }

        $this->info('Order deadlines checked successfully.');
    }
}
