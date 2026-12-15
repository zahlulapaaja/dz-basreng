<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard — PO Basreng Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50/60 text-stone-800 min-h-screen">

    <!-- Top Navbar -->
    <header class="bg-gradient-to-r from-red-900 via-red-800 to-orange-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight">🌶️ Admin Panel — Basreng Bandung</h1>
                <p class="text-xs text-orange-100">Kelola jadwal PO, harga, varian rasa, dan verifikasi pesanan</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('landing') }}" target="_blank"
                    class="bg-white/15 hover:bg-white/25 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                    ↗ Lihat Landing Page
                </a>
                <a href="{{ route('order.create') }}" target="_blank"
                    class="bg-amber-400 hover:bg-amber-300 text-amber-950 text-xs font-bold px-3.5 py-2 rounded-lg transition">
                    + Form Order
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">

        @if(session('ok'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-sm font-semibold">
            ✅ {{ session('ok') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl text-sm font-semibold">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <!-- Statistik Ringkas -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm">
                <div class="text-xs text-stone-500 font-medium">Total Pesanan</div>
                <div class="text-2xl font-extrabold text-stone-800 mt-1">{{ $stats['total_orders'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-amber-200 shadow-sm">
                <div class="text-xs text-amber-700 font-medium">Perlu Verifikasi Bayar</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['need_verify'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm">
                <div class="text-xs text-emerald-700 font-medium">Pesanan Lunas / Proses</div>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['paid_orders'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-orange-100 shadow-sm">
                <div class="text-xs text-stone-500 font-medium">Total Omzet Terverifikasi</div>
                <div class="text-2xl font-extrabold text-red-800 mt-1">
                    Rp{{ number_format($stats['revenue'], 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Panel Pengaturan PO & Varian (Collapsible / Grid) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Pengaturan Jadwal PO, Harga, Rekening & WA -->
            <section class="lg:col-span-7 bg-white p-5 rounded-2xl border border-orange-100 shadow-sm">
                <h2 class="text-base font-bold text-red-900 mb-3 flex items-center gap-2">
                    ⚙️ Pengaturan Pre-Order, Harga & Pembayaran
                </h2>
                <form method="POST" action="{{ route('admin.settings') }}" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Periode Buka PO</label>
                            <input type="text" name="period" value="{{ old('period', $po['period']) }}"
                                class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Estimasi Ready</label>
                            <input type="text" name="ready" value="{{ old('ready', $po['ready']) }}"
                                class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Status Kuota Batch</label>
                            <input type="text" name="quota" value="{{ old('quota', $po['quota']) }}"
                                class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Harga Satuan (Rp)</label>
                            <input type="number" name="price_single" value="{{ old('price_single', $po['price_single']) }}"
                                class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Harga Paket 3 Pcs (Rp)</label>
                            <input type="number" name="price_bundle_3" value="{{ old('price_bundle_3', $po['price_bundle_3']) }}"
                                class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Nomor WA Admin (628xxx)</label>
                            <input type="text" name="wa_number" value="{{ old('wa_number', $po['wa_number']) }}"
                                class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Info Rekening Transfer</label>
                            <input type="text" name="bank_info" value="{{ old('bank_info', $po['bank_info']) }}"
                                class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-600 mb-1">Catatan Jadwal PO di Landing Page</label>
                        <input type="text" name="note" value="{{ old('note', $po['note']) }}"
                            class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                            class="bg-red-800 hover:bg-red-900 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition">
                            Simpan Pengaturan PO
                        </button>
                    </div>
                </form>
            </section>

            <!-- Kelola Varian Produk (Tambah, Edit & Hapus) -->
            <section class="lg:col-span-5 bg-white p-5 rounded-2xl border border-orange-100 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-red-900 flex items-center gap-2">
                        🌶️ Kelola Varian Rasa ({{ $products->count() }})
                    </h2>
                    <button type="button" onclick="document.getElementById('addVariantBox').classList.toggle('hidden')"
                        class="bg-red-800 hover:bg-red-900 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">
                        + Tambah Varian
                    </button>
                </div>

                <!-- Form Tambah Varian Baru -->
                <form id="addVariantBox" method="POST" action="{{ route('admin.product.store') }}"
                    class="hidden p-3.5 rounded-xl border-2 border-dashed border-amber-400 bg-amber-50/60 space-y-2.5">
                    @csrf
                    <div class="text-xs font-bold text-amber-900">✨ Tambah Varian Rasa Baru</div>
                    <div class="grid grid-cols-12 gap-2">
                        <input type="text" name="emoji" placeholder="🔥" value="🌶️"
                            class="col-span-3 text-center text-sm border border-stone-300 rounded-lg px-2 py-1.5 bg-white">
                        <input type="text" name="name" placeholder="Nama varian (mis: Balado Jeruk)"
                            class="col-span-9 text-xs font-semibold border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white" required>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="spice_label" placeholder="Level pedas (mis: Extra Pedas 5/5)"
                            class="text-xs border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white">
                        <input type="number" name="price" value="{{ $po['price_single'] }}" placeholder="Harga satuan"
                            class="text-xs font-semibold border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white">
                    </div>
                    <input type="text" name="description" placeholder="Deskripsi rasa singkat..."
                        class="w-full text-xs border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white">
                    <input type="url" name="image_url" placeholder="URL Foto Produk (opsional)"
                        class="w-full text-xs border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white">
                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" onclick="document.getElementById('addVariantBox').classList.add('hidden')"
                            class="text-xs text-stone-600 px-3 py-1.5 rounded-lg bg-stone-200 font-semibold">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-lg">
                            Simpan Varian
                        </button>
                    </div>
                </form>

                <!-- Daftar Varian yang Ada -->
                <div class="space-y-3 max-h-[540px] overflow-y-auto pr-1">
                    @foreach($products as $prod)
                    <div class="p-3 rounded-xl border border-stone-200 bg-orange-50/40 space-y-2">
                        <form method="POST" action="{{ route('admin.product.update', $prod) }}" class="space-y-2">
                            @csrf
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" name="emoji" value="{{ $prod->emoji ?? '🌶️' }}"
                                    class="w-11 text-center text-sm border border-stone-300 rounded-lg py-1.5 bg-white">
                                <input type="text" name="name" value="{{ $prod->name }}"
                                    class="font-bold text-xs border border-stone-300 rounded-lg px-2.5 py-1.5 flex-1 bg-white" required>
                                <label class="inline-flex items-center gap-1 text-xs font-semibold cursor-pointer">
                                    <input type="checkbox" name="active" value="1" @checked($prod->active) class="accent-red-700 w-4 h-4">
                                    Aktif
                                </label>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="spice_label" value="{{ $prod->spice_label }}"
                                    placeholder="Label pedas"
                                    class="text-xs border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white">
                                <input type="number" name="price" value="{{ $prod->price }}"
                                    class="text-xs font-semibold border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white" required>
                            </div>

                            <input type="text" name="description" value="{{ $prod->description }}"
                                placeholder="Deskripsi singkat varian"
                                class="w-full text-xs border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white">

                            <input type="url" name="image_url" value="{{ $prod->image_url }}"
                                placeholder="URL gambar produk"
                                class="w-full text-xs border border-stone-300 rounded-lg px-2.5 py-1.5 bg-white">

                            <div class="flex items-center justify-between pt-1">
                                <button type="submit"
                                    class="bg-amber-500 hover:bg-amber-600 text-amber-950 text-xs font-bold px-3 py-1.5 rounded-lg">
                                    Simpan Perubahan
                                </button>
                        </form>

                        <form method="POST" action="{{ route('admin.product.destroy', $prod) }}"
                            onsubmit="return confirm('Yakin ingin menghapus varian {{ addslashes($prod->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-100 hover:bg-red-600 text-red-700 hover:text-white text-xs font-bold px-2.5 py-1.5 rounded-lg transition">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
        </div>
        </section>
        </div>

        <!-- Daftar Pesanan -->
        <section class="bg-white p-5 rounded-2xl border border-orange-100 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <h2 class="text-lg font-bold text-red-900">📋 Daftar Pesanan Masuk</h2>

                <form method="GET" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari kode / nama / WA..."
                        class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm">
                    <select name="status" onchange="this.form.submit()"
                        class="border border-stone-300 rounded-lg px-3 py-1.5 text-sm bg-white">
                        <option value="">Semua Status</option>
                        @foreach(['baru','menunggu_verifikasi','dibayar','diproses','dikirim','selesai','batal'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>
                            {{ ucwords(str_replace('_', ' ', $s)) }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-stone-800 text-white text-sm px-3.5 py-1.5 rounded-lg font-semibold">
                        Filter
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="bg-orange-100/70 text-red-950 text-left">
                            <th class="p-3 rounded-tl-xl">Kode & Waktu</th>
                            <th class="p-3">Pembeli</th>
                            <th class="p-3">Rincian Item</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Status Order</th>
                            <th class="p-3 rounded-tr-xl">Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($orders as $o)
                        <tr class="align-top hover:bg-orange-50/30">
                            <td class="p-3 whitespace-nowrap">
                                <a href="{{ route('order.show', $o->code) }}" target="_blank"
                                    class="font-bold text-red-800 hover:underline">
                                    {{ $o->code }}
                                </a>
                                <div class="text-xs text-stone-500 mt-0.5">
                                    {{ $o->created_at?->format('d M Y, H:i') }}
                                </div>
                            </td>
                            <td class="p-3">
                                <div class="font-bold text-stone-800">{{ $o->customer_name }}</div>
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $o->phone)) }}"
                                    target="_blank" class="text-xs text-emerald-700 font-semibold hover:underline">
                                    📱 {{ $o->phone }}
                                </a>
                                <div class="text-xs text-stone-600 mt-1 max-w-xs">{{ $o->address }}</div>
                                @if($o->notes)
                                <div class="text-xs text-amber-800 bg-amber-50 px-2 py-0.5 rounded mt-1 inline-block">
                                    Catatan: {{ $o->notes }}
                                </div>
                                @endif
                            </td>
                            <td class="p-3">
                                <ul class="space-y-1 text-xs">
                                    @foreach($o->items as $item)
                                    <li>
                                        <span class="font-semibold">{{ $item->product->name ?? 'Basreng' }}</span>
                                        × <b>{{ $item->qty }}</b>
                                    </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="p-3 font-bold text-stone-800 whitespace-nowrap">
                                Rp {{ number_format($o->total, 0, ',', '.') }}
                            </td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('admin.status', $o) }}">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()"
                                        class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-semibold bg-white">
                                        @foreach(['baru','menunggu_verifikasi','dibayar','diproses','dikirim','selesai','batal'] as $s)
                                        <option value="{{ $s }}" @selected($o->status === $s)>
                                            {{ ucwords(str_replace('_', ' ', $s)) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="p-3 space-y-2">
                                @forelse($o->payments as $p)
                                <div class="p-2 rounded-lg border border-stone-200 bg-stone-50 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold uppercase">{{ $p->method }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold
                                                    {{ $p->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($p->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                            {{ $p->status }}
                                        </span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-2">
                                        @if($p->proof_path)
                                        <a class="text-blue-600 font-semibold hover:underline" target="_blank"
                                            href="{{ asset('storage/'.$p->proof_path) }}">
                                            🖼️ Lihat Bukti
                                        </a>
                                        @endif
                                        @if(in_array($p->status, ['pending', 'menunggu_verifikasi']))
                                        <form method="POST" action="{{ route('admin.verify', $p) }}" class="inline">
                                            @csrf
                                            <button type="submit" title="Verifikasi"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-2 py-0.5 rounded font-bold">
                                                ✔ Terima
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.reject', $p) }}" class="inline">
                                            @csrf
                                            <button type="submit" title="Tolak"
                                                class="bg-red-600 hover:bg-red-700 text-white px-2 py-0.5 rounded font-bold">
                                                ✘ Tolak
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                @empty
                                <span class="text-xs text-stone-400 italic">Belum konfirmasi bayar</span>
                                @endforelse
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-stone-500">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $orders->links() }}</div>
        </section>

    </main>
</body>

</html>