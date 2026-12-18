<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        Config::$is3ds = (bool) config('midtrans.is_3ds');
    }

    private function getVariants(): array
    {
        $po = Setting::getPoConfig();
        $priceSingle = (int) $po['price_single'];

        $products = Product::where('active', true)->orderBy('id')->get();

        return $products->map(function ($p) use ($priceSingle) {
            return [
                'id'          => $p->id,
                'name'        => $p->name,
                'emoji'       => $p->emoji ?: '🌶️',
                'spice_label' => $p->spice_label ?: 'Varian Spesial',
                'description' => $p->description ?: 'Gurih, renyah, bumbu melimpah!',
                'image_url'   => $p->image_url ?: 'https://drive.google.com/thumbnail?id=1miW0xaxz5OOyvuXGDddAL_PcZggqte_Z&sz=w600',
                'price'       => (int) ($p->price ?: $priceSingle),
            ];
        })->values()->all();
    }

    public function landing()
    {
        return view('landing', [
            'variants' => $this->getVariants(),
            'po'       => Setting::getPoConfig(),
        ]);
    }

    public function create()
    {
        return view('order.create', [
            'variants' => $this->getVariants(),
            'po'       => Setting::getPoConfig(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone'         => ['required', 'string', 'max:20'],
            'address'       => ['required', 'string', 'max:500'],
            'notes'         => ['nullable', 'string', 'max:500'],
            'items'         => ['required', 'array'],
            'items.*'       => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $po = Setting::getPoConfig();
        $priceSingle = (int) $po['price_single'];
        $priceBundle3 = (int) $po['price_bundle_3'];

        $order = DB::transaction(function () use ($data, $priceSingle, $priceBundle3) {
            $products = Product::whereIn('id', array_keys($data['items']))
                ->where('active', true)
                ->get()
                ->keyBy('id');

            $lines = [];
            $totalQty = 0;

            foreach ($data['items'] as $id => $qty) {
                $qty = (int) $qty;
                $id = (int) $id;

                if ($qty > 0 and $products->has($id)) {
                    $product = $products->get($id);
                    $lines[] = [
                        'product_id' => $product->id,
                        'qty'        => $qty,
                        'price'      => $product->price ?: $priceSingle,
                    ];
                    $totalQty += $qty;
                }
            }

            if (empty($lines) or $totalQty <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'Pilih minimal 1 pcs Basreng dulu yaa 🌶️',
                ]);
            }

            $bundles = intdiv($totalQty, 3);
            $remainder = $totalQty % 3;
            $grandTotal = ($bundles * $priceBundle3) + ($remainder * $priceSingle);

            do {
                $code = 'PO-' . strtoupper(Str::random(6));
            } while (Order::where('code', $code)->exists());

            $order = Order::create([
                'code'          => $code,
                'customer_name' => $data['customer_name'],
                'phone'         => $data['phone'],
                'address'       => $data['address'],
                'notes'         => $data['notes'] ?? null,
                'total'         => $grandTotal,
                'status'        => 'baru',
            ]);

            $order->items()->createMany($lines);

            return $order;
        });

        return redirect()
            ->route('order.show', $order->code)
            ->with('ok', 'Pesanan berhasil dibuat! Simpan kode pesananmu dan selesaikan pembayaran di bawah.');
    }

    public function show(string $code)
    {
        $order = Order::with(['items.product', 'payments'])
            ->where('code', strtoupper($code))
            ->firstOrFail();

        // Generate Snap Token jika pesanan masih 'baru' dan belum punya snap_token
        if (($order->status ?? 'baru') === 'baru' and empty($order->snap_token)) {
            $midtransOrderId = $order->code . '-' . time();

            $params = [
                'transaction_details' => [
                    'order_id'     => $midtransOrderId,
                    'gross_amount' => (int) $order->total,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'phone'      => $order->phone,
                    'shipping_address' => [
                        'first_name' => $order->customer_name,
                        'phone'      => $order->phone,
                        'address'    => $order->address,
                    ],
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
                $order->update(['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                // Jika API key Midtrans belum diisi/error, halaman tetap bisa dibuka
                report($e);
            }
        }

        return view('order.show', [
            'order' => $order,
            'po'    => Setting::getPoConfig(),
        ]);
    }

    /**
     * Webhook / Callback otomatis dari server Midtrans
     */
    public function midtransNotification(Request $request)
    {
        try {
            $notif = new Notification();
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid notification'], 400);
        }

        $transactionStatus = $notif->transaction_status;
        $paymentType       = $notif->payment_type;
        $midtransOrderId   = $notif->order_id;
        $fraudStatus       = $notif->fraud_status;
        $transactionId     = $notif->transaction_id;
        $grossAmount       = (int) $notif->gross_amount;

        // Ekstrak kode PO asli dari format "PO-XXXXXX-1734350000"
        $parts = explode('-', $midtransOrderId);
        $orderCode = count($parts) >= 2 ? ($parts[0] . '-' . $parts[1]) : $midtransOrderId;

        $order = Order::where('code', $orderCode)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $isPaid = false;
        $paymentStatus = 'pending';

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $isPaid = true;
                $paymentStatus = 'verified';
            }
        } elseif ($transactionStatus === 'settlement') {
            $isPaid = true;
            $paymentStatus = 'verified';
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $paymentStatus = 'rejected';
            // Reset snap_token agar pembeli bisa membuat transaksi baru jika expired
            $order->update(['snap_token' => null]);
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'menunggu_verifikasi';
        }

        DB::transaction(function () use ($order, $midtransOrderId, $transactionId, $paymentType, $grossAmount, $paymentStatus, $isPaid) {
            Payment::updateOrCreate(
                ['midtrans_order_id' => $midtransOrderId],
                [
                    'order_id'       => $order->id,
                    'method'         => 'midtrans_' . $paymentType,
                    'transaction_id' => $transactionId,
                    'amount'         => $grossAmount,
                    'status'         => $paymentStatus,
                    'paid_at'        => $isPaid ? now() : null,
                ]
            );

            if ($isPaid) {
                $order->update(['status' => 'dibayar']);
            }
        });

        return response()->json(['message' => 'OK']);
    }

    /**
     * Tetap dipertahankan khusus jika pembeli memilih COD
     */
    public function pay(Request $r, string $code)
    {
        $order = Order::with('payments')
            ->where('code', strtoupper($code))
            ->firstOrFail();

        if ($order->status !== 'baru' and $order->payments->whereNotIn('status', ['ditolak', 'rejected'])->isNotEmpty()) {
            return back()->withErrors(['method' => 'Konfirmasi pembayaran untuk pesanan ini sudah tercatat.']);
        }

        $r->validate([
            'method' => ['required', 'in:transfer,cod'],
            'proof'  => ['required_if:method,transfer', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'proof.required_if' => 'Upload foto bukti transfer terlebih dahulu ya 🙏',
            'proof.image'       => 'File bukti bayar harus berupa gambar.',
            'proof.max'         => 'Ukuran gambar maksimal 2MB.',
        ]);

        $proofPath = null;
        if ($r->hasFile('proof')) {
            $proofPath = $r->file('proof')->store('proofs', 'public');
        }

        DB::transaction(function () use ($order, $r, $proofPath) {
            $order->payments()->create([
                'method'     => $r->method,
                'amount'     => $order->total,
                'proof_path' => $proofPath,
                'status'     => 'menunggu_verifikasi',
            ]);

            $order->update([
                'status' => 'menunggu_verifikasi',
            ]);
        });

        return back()->with('ok', 'Konfirmasi pembayaran terkirim! Admin akan segera memverifikasi pesananmu.');
    }
}
