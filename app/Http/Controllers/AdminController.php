<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index(Request $r)
    {
        $this->ensureDefaultProducts();

        $orders = Order::with(['items.product', 'payments'])
            ->when($r->status, fn($q, $s) => $q->where('status', $s))
            ->when($r->search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $po = Setting::getPoConfig();
        $products = Product::orderBy('id')->get();

        $stats = [
            'total_orders' => Order::count(),
            'need_verify'  => Order::where('status', 'menunggu_verifikasi')->count(),
            'paid_orders'  => Order::whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])->count(),
            'revenue'      => Order::whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])->sum('total'),
        ];

        // Rekap total varian dalam periode PO saat ini (mulai dari period_start)
        $periodStart = !empty($po['period_start'])
            ? Carbon::parse($po['period_start'])->startOfDay()
            : now()->startOfMonth();

        $paidStatuses = ['dibayar', 'diproses', 'dikirim', 'selesai'];
        $pendingStatuses = ['baru', 'menunggu_verifikasi'];

        $rawTotals = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', $periodStart)
            ->where('orders.status', '!=', 'batal')
            ->select(
                'order_items.product_id',
                DB::raw("SUM(CASE WHEN orders.status IN ('dibayar','diproses','dikirim','selesai') THEN order_items.qty ELSE 0 END) as paid_qty"),
                DB::raw("SUM(CASE WHEN orders.status IN ('baru','menunggu_verifikasi') THEN order_items.qty ELSE 0 END) as pending_qty"),
                DB::raw("SUM(order_items.qty) as total_qty")
            )
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        $variantRecap = $products->map(function ($prod) use ($rawTotals) {
            $row = $rawTotals->get($prod->id);
            $paidQty = (int) ($row->paid_qty ?? 0);
            $pendingQty = (int) ($row->pending_qty ?? 0);
            $totalQty = (int) ($row->total_qty ?? 0);

            return [
                'id'          => $prod->id,
                'name'        => $prod->name,
                'emoji'       => $prod->emoji ?? '🌶️',
                'spice_label' => $prod->spice_label,
                'image_url'   => $prod->image_url,
                'active'      => $prod->active,
                'paid_qty'    => $paidQty,
                'pending_qty' => $pendingQty,
                'total_qty'   => $totalQty,
            ];
        });

        $recapSummary = [
            'period_start'  => $periodStart->format('d M Y'),
            'total_paid'    => $variantRecap->sum('paid_qty'),
            'total_pending' => $variantRecap->sum('pending_qty'),
            'grand_total'   => $variantRecap->sum('total_qty'),
        ];

        return view('admin.index', compact(
            'orders',
            'po',
            'products',
            'stats',
            'variantRecap',
            'recapSummary'
        ));
    }

    public function updateSettings(Request $r)
    {
        $data = $r->validate([
            'period'         => ['required', 'string', 'max:100'],
            'period_start'   => ['required', 'date'],
            'ready'          => ['required', 'string', 'max:100'],
            'quota'          => ['required', 'string', 'max:100'],
            'note'           => ['nullable', 'string', 'max:300'],
            'price_single'   => ['required', 'integer', 'min:1000'],
            'price_bundle_3' => ['required', 'integer', 'min:1000'],
            'wa_number'      => ['required', 'string', 'max:25'],
            'bank_info'      => ['required', 'string', 'max:150'],
        ]);

        Setting::setMany($data);
        Product::query()->update(['price' => $data['price_single']]);

        return back()->with('ok', 'Pengaturan Pre-Order & Harga berhasil diperbarui!');
    }

    public function storeProduct(Request $r)
    {
        $po = Setting::getPoConfig();

        $data = $r->validate([
            'name'        => ['required', 'string', 'max:100'],
            'emoji'       => ['nullable', 'string', 'max:20'],
            'spice_label' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:255'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'image_url'   => ['nullable', 'url', 'max:500'],
            'price'       => ['nullable', 'integer', 'min:1000'],
        ], [
            'image.image' => 'File foto produk harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'   => 'Ukuran foto maksimal 3 MB.',
        ]);

        $finalImageUrl = 'https://drive.google.com/thumbnail?id=1miW0xaxz5OOyvuXGDddAL_PcZggqte_Z&sz=w600';

        if ($r->hasFile('image')) {
            $path = $r->file('image')->store('products', 'public');
            $finalImageUrl = asset('storage/' . $path);
        } elseif (!empty($data['image_url'])) {
            $finalImageUrl = $data['image_url'];
        }

        Product::create([
            'name'        => $data['name'],
            'emoji'       => $data['emoji'] ?: '🌶️',
            'spice_label' => $data['spice_label'] ?: 'Pedas Gurih',
            'description' => $data['description'] ?: 'Gurih, renyah, bumbu rempah melimpah!',
            'image_url'   => $finalImageUrl,
            'price'       => $data['price'] ?: (int)$po['price_single'],
            'active'      => true,
        ]);

        return back()->with('ok', "Varian baru \"{$data['name']}\" berhasil ditambahkan!");
    }

    public function updateProduct(Request $r, Product $product)
    {
        $data = $r->validate([
            'name'        => ['required', 'string', 'max:100'],
            'emoji'       => ['nullable', 'string', 'max:20'],
            'spice_label' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:255'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'image_url'   => ['nullable', 'string', 'max:500'],
            'price'       => ['required', 'integer', 'min:1000'],
            'active'      => ['nullable', 'boolean'],
        ], [
            'image.image' => 'File foto produk harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'   => 'Ukuran foto maksimal 3 MB.',
        ]);

        $finalImageUrl = $product->image_url;

        if ($r->hasFile('image')) {
            $this->deleteLocalProductImage($product->image_url);
            $path = $r->file('image')->store('products', 'public');
            $finalImageUrl = asset('storage/' . $path);
        } elseif (!empty($data['image_url']) && $data['image_url'] !== $product->image_url) {
            $this->deleteLocalProductImage($product->image_url);
            $finalImageUrl = $data['image_url'];
        }

        $product->update([
            'name'        => $data['name'],
            'emoji'       => $data['emoji'] ?: '🌶️',
            'spice_label' => $data['spice_label'] ?: $product->spice_label,
            'description' => $data['description'] ?? $product->description,
            'image_url'   => $finalImageUrl,
            'price'       => $data['price'],
            'active'      => $r->has('active'),
        ]);

        return back()->with('ok', "Varian \"{$product->name}\" berhasil diperbarui!");
    }

    public function destroyProduct(Product $product)
    {
        if ($product->orderItems()->exists()) {
            $product->update(['active' => false]);

            return back()->with('ok', "Varian \"{$product->name}\" sudah memiliki riwayat pesanan sehingga otomatis dinonaktifkan.");
        }

        $this->deleteLocalProductImage($product->image_url);
        $name = $product->name;
        $product->delete();

        return back()->with('ok', "Varian \"{$name}\" berhasil dihapus permanen.");
    }

    public function verify(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $payment->update([
                'status'  => 'verified',
                'paid_at' => now(),
            ]);

            $payment->order->update([
                'status' => 'dibayar',
            ]);
        });

        return back()->with('ok', "Pembayaran pesanan {$payment->order->code} berhasil diverifikasi.");
    }

    public function reject(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $payment->update(['status' => 'rejected']);
            $payment->order->update(['status' => 'baru']);
        });

        return back()->with('ok', "Pembayaran pesanan {$payment->order->code} ditolak.");
    }

    public function status(Request $r, Order $order)
    {
        $r->validate([
            'status' => ['required', 'in:baru,menunggu_verifikasi,dibayar,diproses,dikirim,selesai,batal'],
        ]);

        $order->update(['status' => $r->status]);

        return back()->with('ok', "Status pesanan {$order->code} diubah menjadi {$r->status}.");
    }

    private function deleteLocalProductImage(?string $url): void
    {
        if (!$url) {
            return;
        }

        $storagePrefix = asset('storage') . '/';
        if (Str::startsWith($url, $storagePrefix)) {
            $relativePath = Str::after($url, $storagePrefix);
            if (Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }
        }
    }

    private function ensureDefaultProducts(): void
    {
        if (Product::count() > 0) {
            return;
        }

        $defaults = [
            [
                'name'        => 'Original Daun Jeruk',
                'emoji'       => '🤍',
                'spice_label' => 'Tidak Pedas (0/5)',
                'description' => 'Gurih renyah dengan aroma segar irisan daun jeruk pilihan.',
                'image_url'   => 'https://drive.google.com/thumbnail?id=1miW0xaxz5OOyvuXGDddAL_PcZggqte_Z&sz=w600',
                'price'       => 35000,
                'active'      => true,
            ],
            [
                'name'        => 'Pedas Manis',
                'emoji'       => '🧡',
                'spice_label' => 'Pedas Manis (3/5)',
                'description' => 'Perpaduan manis legit dan pedas ramah di lidah yang bikin rindu.',
                'image_url'   => 'https://drive.google.com/thumbnail?id=1yngRj4mAOrwc7JETCwMOfbrEA4liHcve&sz=w600',
                'price'       => 35000,
                'active'      => true,
            ],
            [
                'name'        => 'Pedas Asin',
                'emoji'       => '❤️',
                'spice_label' => 'Pedas Nampol (4/5)',
                'description' => 'Pedas nampol dan gurih asin melimpah, favorit pecinta pedas!',
                'image_url'   => 'https://drive.google.com/thumbnail?id=16unJ4kTNcgIQFfHq3_iRflJuluffD_74&sz=w600',
                'price'       => 35000,
                'active'      => true,
            ],
        ];

        foreach ($defaults as $item) {
            Product::create($item);
        }
    }
}
