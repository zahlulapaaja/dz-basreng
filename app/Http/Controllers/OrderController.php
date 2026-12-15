<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const PRICE_SINGLE = 35000;
    private const PRICE_BUNDLE_3 = 100000;
    private const ADMIN_PIN = '1234';

    private function getPoSettings(): array
    {
        $default = [
            'period' => '16 – 24 November',
            'ready'  => '10 Desember',
            'quota'  => 'Tersedia (Terbatas)',
            'note'   => 'Diproduksi fresh setelah PO ditutup agar kerenyahan tetap maksimal saat sampai di tanganmu.',
        ];

        if (Storage::disk('local')->exists('po_settings.json')) {
            $saved = json_decode(Storage::disk('local')->get('po_settings.json'), true);
            if (is_array($saved)) {
                return array_merge($default, $saved);
            }
        }

        return $default;
    }

    public function landing()
    {
        return view('landing', [
            'products' => Product::where('active', true)->get(),
            'po'       => $this->getPoSettings(),
        ]);
    }

    public function updatePo(Request $r)
    {
        $data = $r->validate([
            'pin'    => ['required', 'string'],
            'period' => ['required', 'string', 'max:100'],
            'ready'  => ['required', 'string', 'max:100'],
            'quota'  => ['required', 'string', 'max:100'],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        if ($data['pin'] !== self::ADMIN_PIN) {
            return back()->withErrors(['pin' => 'PIN Admin salah! Perubahan jadwal PO dibatalkan.']);
        }

        unset($data['pin']);
        Storage::disk('local')->put('po_settings.json', json_encode($data, JSON_PRETTY_PRINT));

        return back()->with('ok', 'Jadwal Pre-Order berhasil diperbarui!');
    }

    public function create()
    {
        return view('order.create', [
            'products' => Product::where('active', true)->get(),
            'po'       => $this->getPoSettings(),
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

        $order = DB::transaction(function () use ($data) {
            $products = Product::whereIn('id', array_keys($data['items']))
                ->where('active', true)
                ->get()
                ->keyBy('id');

            $lines = [];
            $totalQty = 0;

            foreach ($data['items'] as $id => $qty) {
                $qty = (int) $qty;
                if ($qty > 0 and isset($products[$id])) {
                    $lines[] = [
                        'product_id' => $id,
                        'qty'        => $qty,
                        'price'      => $products[$id]->price ?? self::PRICE_SINGLE,
                    ];
                    $totalQty += $qty;
                }
            }

            if (empty($lines) or $totalQty <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'Pilih minimal 1 pcs Basreng dulu yaa 🌶️',
                ]);
            }

            // Hitung total dengan promo: Beli 3 = Rp100.000 (bebas mix), sisanya Rp35.000/pcs
            $bundles = intdiv($totalQty, 3);
            $remainder = $totalQty % 3;
            $grandTotal = ($bundles * self::PRICE_BUNDLE_3) + ($remainder * self::PRICE_SINGLE);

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
            ]);

            $order->items()->createMany($lines);

            return $order;
        });

        return redirect()
            ->route('order.show', $order->code)
            ->with('ok', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran di bawah.');
    }

    public function show(string $code)
    {
        $order = Order::with(['items.product', 'payments'])
            ->where('code', $code)
            ->firstOrFail();

        return view('order.show', [
            'order' => $order,
            'po'    => $this->getPoSettings(),
        ]);
    }

    public function pay(Request $r, string $code)
    {
        $order = Order::with('payments')->where('code', $code)->firstOrFail();

        $r->validate([
            'method' => ['required', 'in:transfer,qris,cod'],
            'proof'  => ['required_if:method,transfer,qris', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'proof.required_if' => 'Upload foto bukti transfer/QRIS terlebih dahulu ya 🙏',
            'proof.image'       => 'File bukti bayar harus berupa gambar.',
            'proof.max'         => 'Ukuran gambar maksimal 2MB.',
        ]);

        $proofPath = null;
        if ($r->hasFile('proof')) {
            $proofPath = $r->file('proof')->store('proofs', 'public');
        }

        $order->payments()->create([
            'method'     => $r->method,
            'amount'     => $order->total,
            'proof_path' => $proofPath,
        ]);

        return back()->with('ok', 'Konfirmasi pembayaran terkirim! Admin akan segera memverifikasi pesananmu.');
    }
}
