<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cake;
use App\Models\Order;
// Pastikan import ini ada
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function checkout(Request $request) {
        $cake = Cake::find($request->cake_id);
        
        if (!$cake) {
            return back()->with('error', 'Kue tidak ditemukan');
        }

        // 1. Buat record order di database
        $order = Order::create([
            'number' => 'INV-' . time(),
            'customer_name' => $request->customer_name ?? 'Pembeli Umum',
            'total_price' => $cake->price,
            'status' => 'pending', // Status awal memang pending
        ]);

        // 2. Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $order->number,
                'gross_amount' => (int)$order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
            ],
        ];

        try {
            // 3. Ambil Snap Token
            $snapToken = Snap::getSnapToken($params);
            $order->snap_token = $snapToken;
            $order->save();

            return view('checkout', compact('order', 'snapToken'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}