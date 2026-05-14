<?php


namespace App\Transformers;

use App\Models\Order;

class OrderTransformer
{
    public function transform(Order $order)
    {

        // $delivery_address = optional($order->delivery_address);
        $payment = optional($order->payment);
        return [
            'id' => $order->id,
            'delivery_address' => $order->rate,
            "payment_reference" => $payment->reference,
            "payment_method" => $payment->method,
            'comment' => $order->comment,
            'order_reference' => $order->reference_no,
            "status" => $order->getStatus(),
            'created_at' => $order->created_at,
        ];
    }

    public function collect($collection)
    {
        $transformer = new OrderTransformer();
        return collect($collection)->map(function ($model) use ($transformer) {
            return $transformer->transform($model);
        });
    }
}
