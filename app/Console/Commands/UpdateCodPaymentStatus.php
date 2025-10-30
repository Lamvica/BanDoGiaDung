<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class UpdateCodPaymentStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:update-cod-payment-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update payment status to paid for COD orders that are delivered but still pending payment';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Updating COD payment status...');
        
        // Tìm các đơn hàng COD đã delivered nhưng chưa thanh toán
        $orders = Order::where('payment_method', 'cod')
                      ->where('status', 'delivered')
                      ->where('payment_status', 'pending')
                      ->get();
        
        $count = 0;
        
        foreach ($orders as $order) {
            $order->update(['payment_status' => 'paid']);
            $count++;
            
            $this->line("Updated order #{$order->order_number} - {$order->user->name}");
        }
        
        $this->info("Successfully updated {$count} COD orders to paid status.");
        
        return 0;
    }
}
