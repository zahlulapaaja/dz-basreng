<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $r)
    {
        $orders = Order::with('payments')
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.index', compact('orders'));
    }

    public function verify(Payment $payment)
    {
        $payment->update(['status' => 'verified', 'paid_at' => now()]);
        $payment->order->update(['status' => 'dibayar']);

        return back();
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);

        return back();
    }

    public function status(Request $r, Order $order)
    {
        $r->validate(['status' => 'required|in:baru,dibayar,diproses,dikirim,selesai,batal']);
        $order->update(['status' => $r->status]);

        return back();
    }
}
