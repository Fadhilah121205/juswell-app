<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        // Admin tidak bisa melihat pesanan user
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Gunakan menu Admin > Kelola Pesanan untuk melihat semua pesanan!');
        }
        
        $orders = Order::where('user_id', Auth::id())
                      ->with('payment', 'orderItems.product')
                      ->latest()
                      ->paginate(10);
                      
        return view('orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        // Cek apakah user adalah admin
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.orders.show', $order->id);
        }
        
        // Cek apakah order milik user ini
        if ($order->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk melihat pesanan ini!');
        }
        
        $orderItems = OrderItem::where('order_id', $order->id)
                              ->with('product')
                              ->get();
                              
        return view('orders.show', compact('order', 'orderItems'));
    }
}