<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function create(Order $order)
    {
        // Cek apakah user adalah admin
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.orders.show', $order->id);
        }
        
        // Cek apakah order milik user ini
        if ($order->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk melakukan ini!');
        }
        
        if ($order->payment) {
            return redirect()->route('orders.show', $order->id)
                ->with('info', 'Pembayaran untuk pesanan ini sudah dibuat.');
        }
        
        return view('payment.create', compact('order'));
    }
    
    public function store(Request $request, Order $order)
    {
        // Cek apakah user adalah admin
        if (Auth::user()->is_admin) {
            return back()->with('error', 'Admin tidak bisa melakukan pembayaran!');
        }
        
        // Cek apakah order milik user ini
        if ($order->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk melakukan ini!');
        }
        
        if ($order->payment) {
            return back()->with('error', 'Pembayaran untuk pesanan ini sudah dibuat.');
        }
        
        $request->validate([
            'payment_method' => 'required|string|max:255',
            'proof_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'notes' => 'nullable|string',
        ]);
        
        try {
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->amount = $order->total_amount;
            $payment->payment_method = $request->payment_method;
            $payment->status = 'pending';
            $payment->notes = $request->notes;
            
            if ($request->hasFile('proof_image')) {
                $image = $request->file('proof_image');
                $imageName = 'payment_' . $order->order_number . '_' . time() . '.' . $image->getClientOriginalExtension();
                
                // Pastikan folder ada
                $path = public_path('storage/payments');
                if (!File::exists($path)) {
                    File::makeDirectory($path, 0777, true);
                }
                
                // Pindahkan file ke folder
                $image->move($path, $imageName);
                $payment->proof_image = $imageName;
            }
            
            $payment->save();
            
            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi.');
                
        } catch (\Exception $e) {
            \Log::error('Payment error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengupload bukti pembayaran. Silakan coba lagi.')
                   ->withInput();
        }
    }
}