<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
class OrderController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::all();
        return view('order', compact('products')); // ganti 'order.checkout' → 'order'
    }

    // Simpan order
    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (count($cart) === 0) {
            return redirect('/cart')->with('error', 'Keranjang kosong!');
        }

        // Simpan order ke database (sesuaikan dengan tabel ordermu)
        $order = \App\Models\Order::create([
            'name' => $request->name,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'total' => $request->total,
            'items' => json_encode($cart),
        ]);

        // Bersihkan cart setelah order
        session()->forget('cart');

        // Redirect ke halaman detail pembayaran / struk
        return redirect()->route('order.show', $order->id);
    }

    // Halaman struk / rincian pembayaran
    public function show($id)
    {
        $order = \App\Models\Order::findOrFail($id);

        return view('order.show', compact('order'));
    }
}
