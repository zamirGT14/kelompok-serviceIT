<?php

namespace App\Observers;

use App\Models\Order;

class OrderObserver
{
    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // 1. Auto deduct stock on payment confirmation (pending -> paid/processing)
        if ($order->isDirty('status') && 
            in_array($order->status, ['paid', 'processing']) && 
            $order->getOriginal('status') === 'pending'
        ) {
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($product) {
                    $stockBefore = $product->stock;
                    $product->decrement('stock', $item->quantity);
                    $product->refresh();

                    // Log stock movement
                    $product->stockLogs()->create([
                        'type' => 'out',
                        'quantity' => $item->quantity,
                        'stock_before' => $stockBefore,
                        'stock_after' => $product->stock,
                        'reference_type' => 'order',
                        'reference_id' => $order->id,
                        'note' => "Stock deducted automatically for order #{$order->order_number}.",
                        'performed_by' => auth()->id() ?? $order->customer_id,
                    ]);
                }
            }
        }
    }
}
