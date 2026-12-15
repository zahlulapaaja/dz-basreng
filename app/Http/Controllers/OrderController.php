<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create()
    {
        return view('order.create', [
            'products' => Product::where('active', true)->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_name' => 'required|max:100',
            'phone'         => 'required|max:20',
            'address'       => 'required',
            'notes'         => 'nullable',
            'items'         => 'required|array',
            'items.*'       => 'nullable|integer|min:0',
        ]);

        $order = DB::transaction(function () use ($data) {
            $products = Product::whereIn('id', array_keys($data['items']))
                ->where('active', true)->get()->keyBy('id');

            $lines = [];
            $total = 0;
            foreach ($data['items'] as $id => $qty) {
                if ($qty > 0 && isset($products[$id])) {
                    $price = $products[$id]->price;
                    $lines[] = ['product_id' => $id, 'qty' => $qty, 'price' => $price];
                    $total += $qty * $price;
                }
            }

            abort_if(empty($lines), 422, 'Pilih minimal 1 produk');

            $order = Order::create([
                'code'          => 'PO-' . strtoupper(Str::random(6)),
                'customer_name' => $data['customer_name'],
                'phone'         => $data['phone'],
                'address'       => $data['address'],
                'notes'         => $data['notes'] ?? null,
                'total'         => $total,
            ]);
            $order->items()->createMany($lines);

            return $order;
        });

        return redirect()->route('order.show', $order->code);
    }

    public function show(string $code)
    {
        $order = Order::with('items.product', 'payments')
            ->where('code', $code)->firstOrFail();

        return view('order.show', compact('order'));
    }

    public function pay(Request $r, string $code)
    {
        $order = Order::where('code', $code)->firstOrFail();

        $r->validate([
            'method' => 'required|in:transfer,qris,cod',
            'proof'  => 'required_unless:method,cod|nullable|image|max:2048',
        ]);

        $order->payments()->create([
            'method'     => $r->method,
            'amount'     => $order->total,
            'proof_path' => $r->file('proof')?->store('proofs', 'public'),
        ]);

        return back()->with('ok', 'Pembayaran terkirim, menunggu verifikasi admin.');
    }
}
