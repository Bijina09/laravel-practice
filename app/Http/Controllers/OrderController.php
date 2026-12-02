<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = [
            ['customer' => 'Sumni', 'item' => '20L jar', 'quantity' => 2],
            ['customer' => 'Deepsi', 'item' => '20L jar', 'quantity' => 1]
        ];

        return view('orders', ['orders' => $orders]);   

    }
}
