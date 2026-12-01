<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('cart.index', compact('cartItems', 'total'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        
        try {
            $product = Product::findOrFail($request->product_id);
            
            // Check stock
            if ($product->quantity < $request->quantity) {
                return back()->with('error', 'Stok produk "' . $product->name . '" tidak mencukupi! Stok tersedia: ' . $product->quantity);
            }
            
            $cartItem = Cart::where('user_id', Auth::id())
                            ->where('product_id', $request->product_id)
                            ->first();
            
            if ($cartItem) {
                $newQuantity = $cartItem->quantity + $request->quantity;
                
                if ($product->quantity < $newQuantity) {
                    return back()->with('error', 'Stok produk "' . $product->name . '" tidak mencukupi! Stok tersedia: ' . $product->quantity . ', Total di keranjang: ' . $newQuantity);
                }
                
                $cartItem->update(['quantity' => $newQuantity]);
            } else {
                Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                ]);
            }
            
            return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        } catch (\Exception $e) {
            Log::error('Cart add error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menambah produk ke keranjang.');
        }
    }
    
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk melakukan ini!');
        }
        
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        
        try {
            $product = $cart->product;
            
            if ($product->quantity < $request->quantity) {
                return back()->with('error', 'Stok produk "' . $product->name . '" tidak mencukupi! Stok tersedia: ' . $product->quantity . ', Diminta: ' . $request->quantity);
            }
            
            $cart->update(['quantity' => $request->quantity]);
            
            return back()->with('success', 'Keranjang berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Cart update error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui keranjang.');
        }
    }
    
    public function remove(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk melakukan ini!');
        }
        
        try {
            $cart->delete();
            return back()->with('success', 'Produk berhasil dihapus dari keranjang!');
        } catch (\Exception $e) {
            Log::error('Cart remove error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus produk dari keranjang.');
        }
    }
    
    public function clear()
    {
        try {
            Cart::where('user_id', Auth::id())->delete();
            return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan!');
        } catch (\Exception $e) {
            Log::error('Cart clear error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengosongkan keranjang. Silakan coba lagi.');
        }
    }
}