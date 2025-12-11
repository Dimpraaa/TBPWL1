<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Tambah ke Keranjang (Menggunakan Session)
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk masuk keranjang!');
    }

    // Halaman Keranjang
    public function showCart()
    {
        return view('cart');
    }

    // Proses Checkout (Simpan ke Database)
    public function checkout()
    {
        $cart = session()->get('cart');

        if (!$cart) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        DB::transaction(function () use ($cart) {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // 1. Buat Order Utama
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $total,
                'status' => 'pending'
            ]);

            // 2. Masukkan Item ke OrderDetails
            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price']
                ]);
            }
        });

        // 3. Kosongkan Keranjang
        session()->forget('cart');

        return redirect('/my-orders')->with('success', 'Pesanan berhasil dibuat!');
    }

    // List Pesanan Saya
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.product')->latest()->get();
        return view('my_orders', compact('orders'));
    }

    public function checkoutPage()
    {
        $cart = session()->get('cart');
        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.show')->with('error', 'Keranjang kosong!');
        }
        return view('checkout');
    }

    public function checkoutProcess(Request $request) // Rename dari 'checkout'
    {
        $request->validate([
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:15',
            'note' => 'nullable|string|max:500'
        ]);

        $cart = session()->get('cart');

        // Hitung total dulu
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        DB::transaction(function () use ($cart, $total, $request) {
            // Buat Order dengan Data Lengkap
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $total,
                'status' => 'pending',
                'address' => $request->address,
                'phone' => $request->phone,
                'note' => $request->note
            ]);

            // Simpan Detail Item (Sama seperti sebelumnya)
            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price']
                ]);
            }
        });

        session()->forget('cart');
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil! Mohon tunggu konfirmasi.');
    }
}
