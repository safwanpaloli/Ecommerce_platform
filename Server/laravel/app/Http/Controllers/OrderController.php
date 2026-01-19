<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
     function getOrders(){
        return Order::all();
    }

    function addOrder(Request $request){
        $order = new Order();
        $order->user_id = $request->user_id;
        $order->product_id = $request->product_id;
        $order->quantity = $request->quantity;
        $order->save();
        return response()->json(['message' => 'Order added successfully'], 201);
    }

        function deleteOrder($id){
        Order::destroy($id);
        return response()->json(['message' => 'Order deleted successfully'], 200);
    }
}
