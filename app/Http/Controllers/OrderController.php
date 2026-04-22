<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1'
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'order_date' => now(),
                'total_price' => 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {

                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stock tidak cukup untuk {$product->name}");
                }

                $subtotal = $product->price * $item['qty'];

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal
                ]);

                $product->stock -= $item['qty'];
                $product->save();

                $total += $subtotal;
            }

            $order->update([
                'total_price' => $total
            ]);

            DB::commit();

            return redirect('/orders/create')->with('success', 'Transaksi berhasil');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect('/orders/create')->withErrors($e->getMessage());
        }
    }
}