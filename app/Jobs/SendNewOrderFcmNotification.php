<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\FcmService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNewOrderFcmNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $orderId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $orderId)
    {
        $this->orderId = $orderId;
    }

    /**
     * Execute the job.
     */
    public function handle(FcmService $fcmService): void
    {
        $order = Order::with('items')->find($this->orderId);
        if (!$order) {
            return;
        }

        try {
            $itemsCount = $order->items->count();
            $fcmService->sendToAdmins(
                "✦ New Order #{$order->order_number}",
                "{$order->customer_name} placed an order for EGP " . number_format($order->total, 2) . " ({$itemsCount} items).",
                [
                    'type' => 'new_order',
                    'order_id' => (string) $order->id,
                    'order_number' => $order->order_number,
                    'total' => (string) $order->total,
                ],
                asset('favicon.ico'),
                route('admin.orders.show', $order->id)
            );
        } catch (\Throwable $e) {
            Log::warning("FCM Order notification queued dispatch failed: " . $e->getMessage());
        }
    }
}
