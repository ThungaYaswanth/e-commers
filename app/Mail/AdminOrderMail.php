<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class AdminOrderMail extends Mailable
{
    public $order;

    public function __construct($order)
    {
        $this->order = $order->load('items.product');
    }

    public function build()
    {
        return $this
            ->subject('New Order #' . $this->order->order_number)
            ->view('emails.admin-order');
    }
}