<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class OrderSuccessMail extends Mailable
{
    public $order;

    public function __construct($order)
    {
        $this->order = $order->load('items.product');
    }

    public function build()
    {
        return $this
            ->subject('Order #' . $this->order->order_number . ' Confirmation')
            ->view('emails.order-success');
    }
}