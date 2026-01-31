<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // 🧾 Checkout
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_method'  => 'required|string',
            'payment_method'   => 'required|string',
            'shipping_address' => 'required|string',
            'session_id'       => 'nullable|string'
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->orWhere('session_id', $request->session_id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'message' => 'Cart is empty'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;

            foreach ($cartItems as $item) {
                $subtotal += $item->product->price * $item->quantity;
            }

            $shipping = 50;
            $tax = 0;
            $total = $subtotal + $shipping + $tax;

            $order = Order::create([
                'user_id'         => auth()->id(),
                'shipping_method' => $request->shipping_method,
                'shipping_amount' => $shipping,
                'tax_amount'      => $tax,
                'total'           => $total,
                'payment_method'  => $request->payment_method,
                'shipping_address' => $request->shipping_address,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'price'      => $item->product->price,
                    'quantity'   => $item->quantity,
                ]);
            }

            Cart::whereIn('id', $cartItems->pluck('id'))->delete();

            DB::commit();

            return response()->json([
                'message' => 'Order placed successfully',
                'order'   => $order->load('items')
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
