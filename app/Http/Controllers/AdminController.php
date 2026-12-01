<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }
    
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $recentOrders = Order::with('user', 'payment')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact('totalProducts', 'totalCategories', 'totalOrders', 'recentOrders'));
    }
    
    public function orders(Request $request)
    {
        $query = Order::with('user', 'payment');
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $orders = $query->latest()->paginate(10);
        
        return view('admin.orders', compact('orders'));
    }
    
    public function orderDetail(Order $order)
    {
        $order->load('user', 'payment', 'orderItems.product');
        return view('admin.order-detail', compact('order'));
    }
    
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);
        
        $order->status = $request->status;
        $order->save();
        
        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
    
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,verified,rejected',
        ]);
        
        if ($order->payment) {
            $order->payment->status = $request->payment_status;
            $order->payment->save();
        }
        
        return back()->with('success', 'Status pembayaran berhasil diperbarui!');
    }
}