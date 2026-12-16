<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard — PO Basreng Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-stone-100/80 text-stone-800 min-h-screen antialiased">

    <!-- Top Navbar -->
    <header class="bg-gradient-to-r from-red-950 via-red-900 to-orange-800 text-white shadow-lg sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center text-xl shadow-inner">
                    🌶️
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-extrabold tracking-tight leading-tight">
                        Admin Panel — Basreng Bandung
                    </h1>
                    <p class="text-[11px] sm:text-xs text-orange-200">
                        Pusat kendali jadwal PO, katalog varian, & verifikasi pesanan
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('landing') }}" target="_blank"
                    class="bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                    ↗ Landing Page
                </a>
                <a href="{{ route('order.create') }}" target="_blank"
                    class="bg-amber-400 hover:bg-amber-300 text-amber-950 text-xs font-extrabold px-3.5 py-2 rounded-xl shadow-sm transition">
                    + Form Order
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="bg-red-950/70 hover:bg-red-950 text-white text-xs font-semibold px-3.5 py-2 rounded-lg border border-white/15 transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-6">

        <!-- Alerts -->
        @if(session('ok'))
        <div id="flashAlert" class="flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-2xl text-sm font-semibold shadow-sm">
            <span>✅ {{ session('ok') }}</span>
            <button type="button" onclick="document.getElementById('flashAlert').remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold px-2">✕</button>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-sm font-semibold shadow-sm">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <!-- Statistik Ringkas -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-stone-500 font-semibold">Total Pesanan</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1">{{ $stats['total_orders'] }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-stone-100 flex items-center justify-center text-xl">📦</div>
            </div>

            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-amber-200 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-amber-700 font-semibold">Perlu Verifikasi</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['need_verify'] }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-amber-50 flex items-center justify-center text-xl">⏳</div>
            </div>

            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-emerald-200 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-emerald-700 font-semibold">Lunas / Diproses</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['paid_orders'] }}</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 flex items-center justify-center text-xl">✅</div>
            </div>

            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-red-200/80 shadow-sm flex items-center justify-between">
                <div>
                    <div class="text-xs text-stone-500 font-semibold">Omzet Terverifikasi</div>
                    <div class="text-xl sm:text-2xl font-extrabold text-red-900 mt-1">
                        Rp{{ number_format($stats['revenue'], 0, ',', '.') }}
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-red-50 flex items-center justify-center text-xl">💰</div>
            </div>
        </div>

        <!-- Tab Switcher -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 pb-3">
            <div class="inline-flex flex-wrap bg-stone-200/70 p-1 rounded-xl gap-1">
                <button type="button" id="tabBtnOrders" onclick="switchTab('orders')"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition bg-white text-red-900 shadow-sm">
                    📋 Daftar Pesanan ({{ $orders->total() }})
                </button>
                <button type="button" id="tabBtnRecap" onclick="switchTab('recap')"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition text-stone-600 hover:text-stone-900">
                    📊 Total Varian PO ({{ $recapSummary['grand_total'] }} pcs)
                </button>
                <button type="button" id="tabBtnCatalog" onclick="switchTab('catalog')"
                    class="px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition text-stone-600 hover:text-stone-900">
                    ⚙️ Pengaturan PO & Varian ({{ $products->count() }})
                </button>
            </div>
            <div class="text-xs text-stone-500">
                Periode aktif: <strong class="text-stone-700">{{ $po['period'] }}</strong> • Ready: <strong class="text-stone-700">{{ $po['ready'] }}</strong>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 1: DAFTAR PESANAN MASUK                               -->
        <!-- ========================================================= -->
        <section id="tabOrders" class="bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/80 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-stone-900">Daftar Pesanan Masuk</h2>
                    <p class="text-xs text-stone-500">Cek bukti transfer, ubah status pengiriman, atau hubungi pembeli via WhatsApp</p>
                </div>

                <form method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari kode / nama / WA..."
                        class="border border-stone-300 rounded-xl px-3.5 py-2 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-red-800/20 focus:border-red-800 flex-1 sm:w-56">
                    <select name="status" onchange="this.form.submit()"
                        class="border border-stone-300 rounded-xl px-3 py-2 text-xs sm:text-sm bg-white focus:outline-none focus:border-red-800">
                        <option value="">Semua Status</option>
                        @foreach(['baru','menunggu_verifikasi','dibayar','diproses','dikirim','selesai','batal'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>
                            {{ ucwords(str_replace('_', ' ', $s)) }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-stone-900 hover:bg-stone-800 text-white text-xs sm:text-sm px-4 py-2 rounded-xl font-bold transition">
                        Cari
                    </button>
                    @if(request('search') || request('status'))
                    <a href="{{ route('admin.index') }}" class="text-xs text-stone-500 hover:text-red-700 font-semibold px-2">
                        Reset
                    </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200">
                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="bg-stone-50 text-stone-600 text-xs uppercase tracking-wider text-left border-b border-stone-200">
                            <th class="py-3.5 px-4 font-bold">Kode & Waktu</th>
                            <th class="py-3.5 px-4 font-bold">Data Pembeli</th>
                            <th class="py-3.5 px-4 font-bold">Varian Dipesan</th>
                            <th class="py-3.5 px-4 font-bold">Total</th>
                            <th class="py-3.5 px-4 font-bold">Status Order</th>
                            <th class="py-3.5 px-4 font-bold">Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($orders as $o)
                        @php
                        $statusColors = [
                        'baru' => 'bg-stone-100 text-stone-700 border-stone-300',
                        'menunggu_verifikasi' => 'bg-amber-50 text-amber-800 border-amber-300',
                        'dibayar' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                        'diproses' => 'bg-blue-50 text-blue-800 border-blue-300',
                        'dikirim' => 'bg-purple-50 text-purple-800 border-purple-300',
                        'selesai' => 'bg-teal-50 text-teal-800 border-teal-300',
                        'batal' => 'bg-red-50 text-red-700 border-red-300',
                        ];
                        $badgeClass = $statusColors[$o->status] ?? 'bg-stone-100 text-stone-700 border-stone-300';
                        @endphp
                        <tr class="align-top hover:bg-orange-50/30 transition">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <a href="{{ route('order.show', $o->code) }}" target="_blank"
                                    class="inline-flex items-center gap-1 font-extrabold text-red-900 hover:underline">
                                    {{ $o->code }} <span class="text-[11px]">↗</span>
                                </a>
                                <div class="text-xs text-stone-400 mt-0.5">
                                    {{ $o->created_at?->format('d M Y, H:i') }}
                                </div>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-bold text-stone-900">{{ $o->customer_name }}</div>
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $o->phone)) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1 text-xs text-emerald-700 font-semibold hover:underline mt-0.5">
                                    💬 {{ $o->phone }}
                                </a>
                                <div class="text-xs text-stone-600 mt-1 max-w-xs leading-relaxed">{{ $o->address }}</div>
                                @if($o->notes)
                                <div class="text-[11px] text-amber-900 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-md mt-1.5 inline-block">
                                    📝 {{ $o->notes }}
                                </div>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <ul class="space-y-1 text-xs">
                                    @foreach($o->items as $item)
                                    <li class="flex items-center justify-between gap-3 bg-stone-50 px-2.5 py-1 rounded-lg border border-stone-200/70">
                                        <span class="font-semibold text-stone-700">{{ $item->product->name ?? 'Basreng' }}</span>
                                        <span class="font-extrabold text-red-900">×{{ $item->qty }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </td>

                            <td class="py-3.5 px-4 font-extrabold text-stone-900 whitespace-nowrap">
                                Rp{{ number_format($o->total, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4">
                                <form method="POST" action="{{ route('admin.status', $o) }}">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()"
                                        class="border rounded-xl px-2.5 py-1.5 text-xs font-bold cursor-pointer focus:outline-none {{ $badgeClass }}">
                                        @foreach(['baru','menunggu_verifikasi','dibayar','diproses','dikirim','selesai','batal'] as $s)
                                        <option value="{{ $s }}" @selected($o->status === $s) class="bg-white text-stone-800">
                                            {{ ucwords(str_replace('_', ' ', $s)) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            <td class="py-3.5 px-4 space-y-2 min-w-[200px]">
                                @forelse($o->payments as $p)
                                <div class="p-2.5 rounded-xl border border-stone-200 bg-stone-50/80 text-xs space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-extrabold uppercase text-stone-700">{{ $p->method }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase
                                            {{ $p->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($p->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                            {{ $p->status }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if($p->proof_path)
                                        <button type="button"
                                            onclick="openProofModal('{{ asset('storage/'.$p->proof_path) }}', '{{ $o->code }}')"
                                            class="bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-lg font-bold transition">
                                            🖼️ Bukti
                                        </button>
                                        @endif

                                        @if(in_array($p->status, ['pending', 'menunggu_verifikasi']))
                                        <form method="POST" action="{{ route('admin.verify', $p) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded-lg font-bold transition">
                                                ✔ Terima
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.reject', $p) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded-lg font-bold transition">
                                                ✘ Tolak
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                @empty
                                <span class="text-xs text-stone-400 italic">Belum ada konfirmasi</span>
                                @endforelse
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-stone-400 text-sm">
                                Belum ada data pesanan yang sesuai.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">{{ $orders->links() }}</div>
        </section>

        <!-- ========================================================= -->
        <!-- TAB 2: REKAP TOTAL VARIAN DALAM PERIODE PO SAAT INI       -->
        <!-- ========================================================= -->
        <section id="tabRecap" class="hidden bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/80 shadow-sm space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-stone-900">
                        📊 Rekap Total Varian — Periode PO ({{ $po['period'] }})
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Menghitung pesanan masuk sejak <strong class="text-stone-700">{{ $recapSummary['period_start'] }}</strong> (tidak termasuk pesanan berstatus <em>Batal</em>).
                    </p>
                </div>

                <button type="button" onclick="copyRecapText()" id="copyRecapBtn"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-4 py-2.5 rounded-xl shadow-sm transition">
                    📋 Salin Rekap Produksi
                </button>
            </div>

            <!-- Ringkasan 3 Kartu -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                    <div class="text-xs font-bold text-emerald-800">✅ Sudah Lunas / Siap Produksi</div>
                    <div class="text-2xl font-extrabold text-emerald-900 mt-1">{{ $recapSummary['total_paid'] }} <span class="text-sm font-semibold">pcs</span></div>
                    <div class="text-[11px] text-emerald-700 mt-0.5">Status: Dibayar, Diproses, Dikirim, Selesai</div>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
                    <div class="text-xs font-bold text-amber-800">⏳ Menunggu Bayar / Verifikasi</div>
                    <div class="text-2xl font-extrabold text-amber-900 mt-1">{{ $recapSummary['total_pending'] }} <span class="text-sm font-semibold">pcs</span></div>
                    <div class="text-[11px] text-amber-700 mt-0.5">Status: Baru & Menunggu Verifikasi</div>
                </div>

                <div class="p-4 rounded-2xl bg-red-50/70 border border-red-200">
                    <div class="text-xs font-bold text-red-900">📦 Total Keseluruhan PO Ini</div>
                    <div class="text-2xl font-extrabold text-red-950 mt-1">{{ $recapSummary['grand_total'] }} <span class="text-sm font-semibold">pcs</span></div>
                    <div class="text-[11px] text-red-800 mt-0.5">Estimasi Ready: {{ $po['ready'] }}</div>
                </div>
            </div>

            <!-- Tabel Rincian Per Varian -->
            <div class="overflow-x-auto rounded-xl border border-stone-200">
                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="bg-stone-50 text-stone-600 text-xs uppercase tracking-wider text-left border-b border-stone-200">
                            <th class="py-3.5 px-4 font-bold">Varian Rasa</th>
                            <th class="py-3.5 px-4 font-bold text-center">Lunas / Produksi</th>
                            <th class="py-3.5 px-4 font-bold text-center">Menunggu Bayar</th>
                            <th class="py-3.5 px-4 font-bold text-center">Total Dipesan</th>
                            <th class="py-3.5 px-4 font-bold">Porsi (%)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @php
                        $grandTotal = max(1, $recapSummary['grand_total']);
                        @endphp
                        @forelse($variantRecap as $item)
                        @php
                        $pct = $recapSummary['grand_total'] > 0
                        ? round(($item['total_qty'] / $grandTotal) * 100, 1)
                        : 0;
                        @endphp
                        <tr class="hover:bg-orange-50/30 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}"
                                        class="w-11 h-11 rounded-xl object-cover border border-stone-200 flex-shrink-0">
                                    <div>
                                        <div class="font-extrabold text-stone-900">
                                            {{ $item['emoji'] }} {{ $item['name'] }}
                                        </div>
                                        <div class="text-xs text-stone-500">{{ $item['spice_label'] }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-block bg-emerald-100 text-emerald-900 font-extrabold px-3 py-1 rounded-lg text-xs">
                                    {{ $item['paid_qty'] }} pcs
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-block bg-amber-100 text-amber-900 font-bold px-3 py-1 rounded-lg text-xs">
                                    {{ $item['pending_qty'] }} pcs
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-center font-extrabold text-base text-red-900">
                                {{ $item['total_qty'] }} pcs
                            </td>

                            <td class="py-3.5 px-4 min-w-[160px]">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2.5 bg-stone-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-red-800 to-orange-500 rounded-full"
                                            style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-stone-600 w-11 text-right">{{ $pct }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-stone-400 text-sm">
                                Belum ada data varian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-stone-100/90 font-extrabold text-stone-900 border-t-2 border-stone-300">
                            <td class="py-3.5 px-4">TOTAL SEMUA VARIAN</td>
                            <td class="py-3.5 px-4 text-center text-emerald-800">{{ $recapSummary['total_paid'] }} pcs</td>
                            <td class="py-3.5 px-4 text-center text-amber-800">{{ $recapSummary['total_pending'] }} pcs</td>
                            <td class="py-3.5 px-4 text-center text-red-950 text-base">{{ $recapSummary['grand_total'] }} pcs</td>
                            <td class="py-3.5 px-4 text-xs text-stone-500">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Teks tersembunyi untuk disalin ke WhatsApp dapur -->
            <textarea id="recapClipboardText" class="hidden" readonly>REKAP PRODUKSI BASRENG BANDUNG
Periode PO: {{ $po['period'] }}
Estimasi Ready: {{ $po['ready'] }}

@foreach($variantRecap as $item)
- {{ $item['name'] }}: {{ $item['paid_qty'] }} pcs lunas (Total masuk: {{ $item['total_qty'] }} pcs)
@endforeach

Total Lunas/Siap Produksi: {{ $recapSummary['total_paid'] }} pcs
Total Menunggu Bayar: {{ $recapSummary['total_pending'] }} pcs
Grand Total: {{ $recapSummary['grand_total'] }} pcs</textarea>
        </section>

        <!-- ========================================================= -->
        <!-- TAB 3: PENGATURAN PO & KELOLA VARIAN PRODUK               -->
        <!-- ========================================================= -->
        <div id="tabCatalog" class="hidden grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Pengaturan Jadwal PO, Harga, Rekening & WA -->
            <section class="lg:col-span-5 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/80 shadow-sm h-fit">
                <div class="mb-4">
                    <h2 class="text-base font-extrabold text-red-950 flex items-center gap-2">
                        ⚙️ Pengaturan Jadwal PO & Harga
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">Perubahan otomatis tampil di Landing Page & Form Checkout</p>
                </div>

                <form method="POST" action="{{ route('admin.settings') }}" class="space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Label Periode PO</label>
                            <input type="text" name="period" value="{{ old('period', $po['period']) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-red-800" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Mulai Hitung Rekap PO</label>
                            <input type="date" name="period_start" value="{{ old('period_start', $po['period_start'] ?? now()->startOfMonth()->toDateString()) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-red-800" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Estimasi Ready</label>
                            <input type="text" name="ready" value="{{ old('ready', $po['ready']) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-red-800" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Status Kuota Batch</label>
                            <input type="text" name="quota" value="{{ old('quota', $po['quota']) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-red-800" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Harga Satuan (Rp)</label>
                            <input type="number" name="price_single" value="{{ old('price_single', $po['price_single']) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-red-800" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Harga Paket 3 Pcs (Rp)</label>
                            <input type="number" name="price_bundle_3" value="{{ old('price_bundle_3', $po['price_bundle_3']) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-red-800" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Nomor WA Admin (628xxx)</label>
                            <input type="text" name="wa_number" value="{{ old('wa_number', $po['wa_number']) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-red-800" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Info Rekening Transfer</label>
                            <input type="text" name="bank_info" value="{{ old('bank_info', $po['bank_info']) }}"
                                class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-red-800" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Catatan Jadwal PO di Landing Page</label>
                        <textarea name="note" rows="2"
                            class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-red-800">{{ old('note', $po['note']) }}</textarea>
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                            class="w-full bg-red-900 hover:bg-red-800 text-white text-sm font-extrabold px-5 py-2.5 rounded-xl shadow-sm transition">
                            💾 Simpan Pengaturan PO
                        </button>
                    </div>
                </form>
            </section>

            <!-- Kelola Varian Produk (Tambah, Upload Foto, Edit & Hapus) -->
            <section class="lg:col-span-7 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/80 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-red-950 flex items-center gap-2">
                            🌶️ Katalog Varian Rasa ({{ $products->count() }})
                        </h2>
                        <p class="text-xs text-stone-500 mt-0.5">Upload foto produk langsung dari galeri atau gunakan link URL</p>
                    </div>
                    <button type="button" onclick="document.getElementById('addVariantBox').classList.toggle('hidden')"
                        class="bg-red-900 hover:bg-red-800 text-white text-xs font-extrabold px-3.5 py-2 rounded-xl shadow-sm transition">
                        + Tambah Varian Baru
                    </button>
                </div>

                <!-- Form Tambah Varian Baru -->
                <form id="addVariantBox" method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data"
                    class="hidden p-4 rounded-2xl border-2 border-dashed border-amber-400 bg-amber-50/60 space-y-3">
                    @csrf
                    <div class="text-xs font-extrabold text-amber-950">✨ Tambah Varian Rasa Baru</div>

                    <div class="flex flex-col sm:flex-row gap-3 items-start">
                        <div class="w-20 h-20 rounded-xl overflow-hidden border border-amber-300 bg-white flex-shrink-0 flex items-center justify-center">
                            <img id="newProdPreview" src="https://drive.google.com/thumbnail?id=1miW0xaxz5OOyvuXGDddAL_PcZggqte_Z&sz=w300"
                                alt="Preview" class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 w-full space-y-2">
                            <div class="grid grid-cols-12 gap-2">
                                <input type="text" name="emoji" placeholder="🔥" value="🌶️"
                                    class="col-span-3 sm:col-span-2 text-center text-sm border border-stone-300 rounded-xl px-2 py-2 bg-white">
                                <input type="text" name="name" placeholder="Nama varian (mis: Balado Daun Jeruk)"
                                    class="col-span-9 sm:col-span-10 text-xs font-bold border border-stone-300 rounded-xl px-3 py-2 bg-white" required>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="spice_label" placeholder="Level pedas (mis: Pedas 4/5)"
                                    class="text-xs border border-stone-300 rounded-xl px-3 py-2 bg-white">
                                <input type="number" name="price" value="{{ $po['price_single'] }}" placeholder="Harga satuan"
                                    class="text-xs font-bold border border-stone-300 rounded-xl px-3 py-2 bg-white">
                            </div>
                        </div>
                    </div>

                    <input type="text" name="description" placeholder="Deskripsi rasa singkat..."
                        class="w-full text-xs border border-stone-300 rounded-xl px-3 py-2 bg-white">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-stone-600 mb-1">Upload Foto Produk (JPG/PNG/WEBP)</label>
                            <input type="file" name="image" accept="image/*"
                                onchange="previewImage(this, 'newProdPreview')"
                                class="w-full text-xs text-stone-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-200 file:text-amber-950 hover:file:bg-amber-300 bg-white border border-stone-300 rounded-xl p-1">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-stone-600 mb-1">Atau Tempel URL Gambar (Opsional)</label>
                            <input type="url" name="image_url" placeholder="https://..."
                                class="w-full text-xs border border-stone-300 rounded-xl px-3 py-2 bg-white">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" onclick="document.getElementById('addVariantBox').classList.add('hidden')"
                            class="text-xs text-stone-700 px-3.5 py-2 rounded-xl bg-stone-200 hover:bg-stone-300 font-bold">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-4 py-2 rounded-xl shadow-sm">
                            Simpan Varian
                        </button>
                    </div>
                </form>

                <!-- Daftar Varian yang Ada -->
                <div class="space-y-3.5">
                    @foreach($products as $prod)
                    <div class="p-4 rounded-2xl border {{ $prod->active ? 'border-stone-200 bg-stone-50/70' : 'border-stone-200 bg-stone-100/80 opacity-75' }} space-y-3">
                        <form method="POST" action="{{ route('admin.product.update', $prod) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div class="flex flex-col sm:flex-row gap-3.5 items-start">
                                <div class="relative w-20 h-20 rounded-xl overflow-hidden border border-stone-300 bg-white flex-shrink-0 shadow-sm">
                                    <img id="preview_prod_{{ $prod->id }}" src="{{ $prod->image_url }}" alt="{{ $prod->name }}"
                                        class="w-full h-full object-cover">
                                </div>

                                <div class="flex-1 w-full space-y-2">
                                    <div class="flex items-center gap-2">
                                        <input type="text" name="emoji" value="{{ $prod->emoji ?? '🌶️' }}"
                                            class="w-11 text-center text-sm border border-stone-300 rounded-xl py-1.5 bg-white">
                                        <input type="text" name="name" value="{{ $prod->name }}"
                                            class="font-bold text-xs sm:text-sm border border-stone-300 rounded-xl px-3 py-1.5 flex-1 bg-white" required>
                                        <label class="inline-flex items-center gap-1.5 text-xs font-bold cursor-pointer bg-white border border-stone-200 px-2.5 py-1.5 rounded-xl">
                                            <input type="checkbox" name="active" value="1" @checked($prod->active) class="accent-red-800 w-4 h-4">
                                            Aktif
                                        </label>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" name="spice_label" value="{{ $prod->spice_label }}"
                                            placeholder="Label pedas"
                                            class="text-xs border border-stone-300 rounded-xl px-3 py-1.5 bg-white">
                                        <input type="number" name="price" value="{{ $prod->price }}"
                                            class="text-xs font-bold border border-stone-300 rounded-xl px-3 py-1.5 bg-white" required>
                                    </div>

                                    <input type="text" name="description" value="{{ $prod->description }}"
                                        placeholder="Deskripsi singkat varian"
                                        class="w-full text-xs border border-stone-300 rounded-xl px-3 py-1.5 bg-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 border-t border-stone-200/80">
                                <div>
                                    <label class="block text-[11px] font-semibold text-stone-500 mb-1">Ganti Foto (Upload File)</label>
                                    <input type="file" name="image" accept="image/*"
                                        onchange="previewImage(this, 'preview_prod_{{ $prod->id }}')"
                                        class="w-full text-xs text-stone-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-stone-200 file:text-stone-800 hover:file:bg-stone-300 bg-white border border-stone-300 rounded-xl p-1">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-stone-500 mb-1">URL Gambar Saat Ini</label>
                                    <input type="text" name="image_url" value="{{ $prod->image_url }}"
                                        placeholder="URL gambar produk"
                                        class="w-full text-xs border border-stone-300 rounded-xl px-3 py-1.5 bg-white text-stone-600">
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <button type="submit"
                                    class="bg-amber-400 hover:bg-amber-500 text-amber-950 text-xs font-extrabold px-4 py-2 rounded-xl shadow-sm transition">
                                    Simpan Perubahan
                                </button>
                        </form>

                        <form method="POST" action="{{ route('admin.product.destroy', $prod) }}"
                            onsubmit="return confirm('Yakin ingin menghapus varian {{ addslashes($prod->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-50 hover:bg-red-600 text-red-700 hover:text-white border border-red-200 text-xs font-bold px-3 py-2 rounded-xl transition">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </section>
        </div>

    </main>

    <!-- Modal Pratinjau Bukti Transfer -->
    <div id="proofModal" onclick="if(event.target === this) closeProofModal()"
        class="hidden fixed inset-0 bg-stone-950/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
            <div class="px-4 py-3 border-b border-stone-200 flex items-center justify-between">
                <span class="font-extrabold text-sm text-stone-900" id="proofModalTitle">Bukti Pembayaran</span>
                <button type="button" onclick="closeProofModal()" class="text-stone-500 hover:text-stone-900 font-bold text-sm px-2">✕</button>
            </div>
            <div class="p-4 bg-stone-100 flex justify-center max-h-[75vh] overflow-auto">
                <img id="proofModalImg" src="" alt="Bukti Transfer" class="max-w-full rounded-xl shadow">
            </div>
            <div class="px-4 py-3 border-t border-stone-200 flex justify-between items-center bg-white">
                <a id="proofModalLink" href="#" target="_blank" class="text-xs font-bold text-blue-600 hover:underline">
                    ↗ Buka Ukuran Penuh
                </a>
                <button type="button" onclick="closeProofModal()" class="bg-stone-800 text-white text-xs font-bold px-4 py-2 rounded-xl">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            const ordersSec = document.getElementById('tabOrders');
            const recapSec = document.getElementById('tabRecap');
            const catalogSec = document.getElementById('tabCatalog');

            const btnOrders = document.getElementById('tabBtnOrders');
            const btnRecap = document.getElementById('tabBtnRecap');
            const btnCatalog = document.getElementById('tabBtnCatalog');

            const activeBtnClass = 'px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition bg-white text-red-900 shadow-sm';
            const inactiveBtnClass = 'px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition text-stone-600 hover:text-stone-900';

            ordersSec.classList.add('hidden');
            recapSec.classList.add('hidden');
            catalogSec.classList.add('hidden');
            catalogSec.classList.remove('grid');

            btnOrders.className = inactiveBtnClass;
            btnRecap.className = inactiveBtnClass;
            btnCatalog.className = inactiveBtnClass;

            if (tab === 'catalog') {
                catalogSec.classList.remove('hidden');
                catalogSec.classList.add('grid');
                btnCatalog.className = activeBtnClass;
                localStorage.setItem('admin_active_tab', 'catalog');
            } else if (tab === 'recap') {
                recapSec.classList.remove('hidden');
                btnRecap.className = activeBtnClass;
                localStorage.setItem('admin_active_tab', 'recap');
            } else {
                ordersSec.classList.remove('hidden');
                btnOrders.className = activeBtnClass;
                localStorage.setItem('admin_active_tab', 'orders');
            }
        }

        function copyRecapText() {
            const text = document.getElementById('recapClipboardText').value;
            navigator.clipboard.writeText(text).then(() => {
                const btn = document.getElementById('copyRecapBtn');
                const original = btn.textContent;
                btn.textContent = '✅ Rekap Tersalin!';
                setTimeout(() => btn.textContent = original, 2000);
            });
        }

        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(previewId);
                    if (img) img.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openProofModal(url, code) {
            document.getElementById('proofModalTitle').textContent = 'Bukti Pembayaran — ' + code;
            document.getElementById('proofModalImg').src = url;
            document.getElementById('proofModalLink').href = url;
            document.getElementById('proofModal').classList.remove('hidden');
        }

        function closeProofModal() {
            document.getElementById('proofModal').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedTab = localStorage.getItem('admin_active_tab');
            if ((savedTab === 'catalog' || savedTab === 'recap') && !window.location.search.includes('page=') && !window.location.search.includes('search=') && !window.location.search.includes('status=')) {
                switchTab(savedTab);
            }
        });
    </script>
</body>

</html>