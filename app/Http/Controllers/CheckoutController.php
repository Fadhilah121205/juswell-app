<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        // Cek apakah user adalah admin
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Admin tidak bisa melakukan checkout!');
        }
        
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }
        
        // Debug: Log semua cart items
        Log::info('Checkout - Cart items for user ' . Auth::id());
        foreach ($cartItems as $item) {
            Log::info('Product: ' . $item->product->name . 
                      ', Cart Qty: ' . $item->quantity . 
                      ', Available: ' . $item->product->is_available . 
                      ', Stock: ' . $item->product->quantity);
        }
        
        // Check stock availability dengan detail error
        foreach ($cartItems as $item) {
            if (!$item->product->is_available) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk "' . $item->product->name . '" tidak tersedia!');
            }
            
            if ($item->product->quantity < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok produk "' . $item->product->name . '" tidak mencukupi! Stok tersedia: ' . $item->product->quantity . ', Diminta: ' . $item->quantity);
            }
        }
        
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('checkout.index', compact('cartItems', 'total'));
    }
    
    public function process(Request $request)
    {
        // Cek apakah user adalah admin
        if (Auth::user()->is_admin) {
            return back()->with('error', 'Admin tidak bisa melakukan checkout!');
        }
        
        $request->validate([
            'shipping_address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Ambil cart items lagi untuk memastikan data terbaru
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
            
            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
            }
            
            // Check stock availability lagi dengan detail
            foreach ($cartItems as $item) {
                if (!$item->product->is_available) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Produk "' . $item->product->name . '" tidak tersedia!');
                }
                
                if ($item->product->quantity < $item->quantity) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Stok produk "' . $item->product->name . '" tidak mencukupi! Stok tersedia: ' . $item->product->quantity . ', Diminta: ' . $item->quantity);
                }
            }
            
            // Hitung total
            $subtotal = $cartItems->sum(function($item) {
                return $item->product->price * $item->quantity;
            });
            $shipping = 10000;
            $total = $subtotal + $shipping;
            
            // Buat order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'phone_number' => $request->phone_number,
                'notes' => $request->notes,
            ]);
            
            // Buat order items dan update stok
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
                
                // Kurangi stok produk
                $product = $item->product;
                $product->quantity -= $item->quantity;
                $product->save();
                
                Log::info('Updated stock for ' . $product->name . ': ' . ($product->quantity + $item->quantity) . ' -> ' . $product->quantity);
            }
            
            // Kosongkan keranjang
            Cart::where('user_id', Auth::id())->delete();
            
            DB::commit();
            
            return redirect()->route('payment.create', $order->id)
                ->with('success', 'Pesanan #' . $order->order_number . ' berhasil dibuat! Silakan lakukan pembayaran.');
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Checkout process error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.')
                   ->withInput();
        }
    }
}