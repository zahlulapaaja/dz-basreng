<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form PO Basreng Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --merah-tua: #7a1f1f;
            --merah: #c0392b;
            --oranye: #e67e22;
            --oranye-terang: #f39c12;
            --krem: #f6e9d7;
            --putih: #fffdf9;
            --teks: #3b2418;
            --teks-sekunder: #8a6a4a;
            --hijau: #1e6b38;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #f6e9d7 0%, #f0dcbb 100%);
            color: var(--teks);
            padding: 0 0 96px;
            min-height: 100vh;
        }

        /* ================= HEADER ================= */
        .header {
            background: linear-gradient(135deg, var(--merah-tua), var(--merah) 60%, var(--oranye));
            color: #fff;
            padding: 28px 20px 42px;
            text-align: center;
            border-bottom-left-radius: 32px;
            border-bottom-right-radius: 32px;
            box-shadow: 0 8px 22px rgba(122, 31, 31, 0.2);
            position: relative;
            overflow: hidden;
        }

        .header::before,
        .header::after {
            content: "🌶️";
            position: absolute;
            font-size: 46px;
            opacity: .2;
            pointer-events: none;
        }

        .header::before {
            top: 12px;
            left: 20px;
            transform: rotate(-15deg);
        }

        .header::after {
            bottom: 14px;
            right: 20px;
            transform: rotate(15deg);
        }

        .header-inner {
            max-width: 1020px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #ffe4b0;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 8px;
            background: rgba(255, 255, 255, 0.14);
            padding: 5px 14px;
            border-radius: 999px;
            transition: background 0.15s;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        .brand {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(32px, 5vw, 44px);
            line-height: 1.05;
            text-shadow: 0 3px 0 rgba(0, 0, 0, .15);
            margin: 4px 0 0;
        }

        .brand .accent {
            color: #ffe4b0;
        }

        .tagline {
            margin: 6px 0 0;
            font-size: 14.5px;
            opacity: .95;
        }

        /* ================= PROMO BANNER ================= */
        .top-strip-wrap {
            max-width: 1020px;
            margin: -20px auto 0;
            padding: 0 16px;
            position: relative;
            z-index: 5;
        }

        .promo-banner {
            background: var(--oranye-terang);
            color: #5b2b00;
            font-weight: 700;
            font-size: 13.5px;
            text-align: center;
            padding: 11px 18px;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(122, 31, 31, .16);
        }

        /* ================= MAIN LAYOUT ================= */
        .page-container {
            max-width: 1020px;
            margin: 22px auto 0;
            padding: 0 16px;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: start;
        }

        @media (min-width: 820px) {
            body {
                padding-bottom: 56px;
            }

            .checkout-grid {
                grid-template-columns: 1.35fr 0.95fr;
                gap: 24px;
            }

            .sidebar-column {
                position: sticky;
                top: 22px;
            }
        }

        /* ================= CARDS ================= */
        .card {
            background: var(--putih);
            border-radius: 20px;
            padding: 20px 18px;
            margin-bottom: 18px;
            box-shadow: 0 6px 18px rgba(122, 31, 31, .07);
            border: 1px solid #f0e0c8;
        }

        @media (min-width: 820px) {
            .card {
                padding: 24px;
            }
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .card h3 {
            margin: 0;
            font-family: 'Baloo 2', cursive;
            font-size: 19px;
            color: var(--merah-tua);
        }

        .card-badge {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--merah);
            background: #fff2e2;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid #f3d5b5;
        }

        /* ================= FORM INPUTS ================= */
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }

        @media (min-width: 600px) {
            .form-row-2 {
                grid-template-columns: 1fr 1fr;
            }
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        label.field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--teks);
        }

        input[type=text],
        input[type=tel],
        textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1.5px solid #e6d3b3;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            background: #fffaf1;
            color: var(--teks);
            outline: none;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }

        input[type=text]:focus,
        input[type=tel]:focus,
        textarea:focus {
            border-color: var(--oranye);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(230, 126, 34, 0.14);
        }

        .hint {
            font-size: 11.5px;
            color: #9a7a5c;
            margin-top: 4px;
        }

        /* ================= PRODUCT VARIANTS ================= */
        .varian {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 12px;
            border-radius: 16px;
            border: 1.5px solid #f2e6cf;
            background: #fffcf6;
            margin-bottom: 12px;
            transition: border-color 0.15s, background 0.15s, transform 0.1s;
        }

        .varian:last-child {
            margin-bottom: 0;
        }

        .varian.is-selected {
            border-color: var(--oranye);
            background: #fff7e8;
        }

        .swatch {
            width: 72px;
            height: 72px;
            border-radius: 14px;
            flex: 0 0 auto;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .14);
            border: 2px solid #fff;
            background: #f3e1c3;
        }

        .swatch img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .swatch .badge {
            position: absolute;
            bottom: -2px;
            right: -2px;
            font-size: 13px;
            background: #fff;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        .varian-info {
            flex: 1;
            min-width: 0;
        }

        .varian-title-row {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .varian-info .nama {
            font-weight: 700;
            font-size: 15px;
            color: var(--merah-tua);
        }

        .spice-tag {
            font-size: 10.5px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            background: #fff0db;
            color: var(--merah);
            border: 1px solid #f2d4b0;
        }

        .varian-info .desk {
            font-size: 12px;
            color: var(--teks-sekunder);
            margin-top: 3px;
            line-height: 1.4;
        }

        .varian-info .harga-satuan {
            display: inline-block;
            margin-top: 5px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--merah);
        }

        .stepper {
            display: flex;
            align-items: center;
            background: #f6e9d7;
            border: 1px solid #e6d1ae;
            border-radius: 12px;
            overflow: hidden;
            flex: 0 0 auto;
            position: relative;
            z-index: 2;
        }

        .stepper button {
            width: 38px;
            height: 38px;
            border: none;
            background: transparent;
            font-size: 20px;
            font-weight: 700;
            color: var(--merah-tua);
            cursor: pointer;
            transition: background 0.12s;
            user-select: none;
            touch-action: manipulation;
        }

        .stepper button:hover {
            background: #ebd7b5;
        }

        .stepper button:active {
            background: #dfc395;
        }

        .stepper input {
            width: 36px;
            text-align: center;
            border: none;
            background: transparent;
            font-size: 15px;
            font-weight: 700;
            color: var(--teks);
            padding: 0;
            box-shadow: none !important;
        }

        /* ================= SIDEBAR SUMMARY & PO INFO ================= */
        .po-mini-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }

        .po-mini-box {
            background: #fff8ec;
            border: 1.5px dashed var(--merah);
            border-radius: 12px;
            padding: 10px;
            text-align: center;
        }

        .po-mini-box span {
            display: block;
            font-size: 10.5px;
            color: var(--teks-sekunder);
            margin-bottom: 2px;
        }

        .po-mini-box strong {
            font-size: 12.5px;
            color: var(--merah-tua);
        }

        .summary-items {
            border-top: 1px dashed #e6d3b3;
            border-bottom: 1px dashed #e6d3b3;
            padding: 12px 0;
            margin: 12px 0;
            font-size: 13px;
        }

        .summary-empty {
            color: #9a7a5c;
            font-style: italic;
            text-align: center;
            padding: 6px 0;
            font-size: 12.5px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            gap: 8px;
        }

        .summary-line:last-child {
            margin-bottom: 0;
        }

        .savings-pill {
            display: none;
            background: #e8f8ee;
            color: var(--hijau);
            border: 1px solid #b7e4c7;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 14px;
        }

        .total-box {
            background: linear-gradient(135deg, var(--merah-tua), var(--merah));
            color: #fff;
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            box-shadow: 0 6px 16px rgba(122, 31, 31, .22);
        }

        .total-box .label {
            font-size: 13px;
            opacity: .92;
        }

        .total-box .qty-note {
            font-size: 11.5px;
            opacity: .88;
            margin-top: 2px;
        }

        .total-box .amount {
            font-family: 'Baloo 2', cursive;
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--oranye-terang), var(--oranye));
            color: #4a2200;
            font-family: 'Baloo 2', cursive;
            font-size: 19px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(230, 126, 34, .35);
            transition: transform .12s, box-shadow .12s;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(230, 126, 34, .45);
        }

        .btn-submit:active {
            transform: scale(.98);
        }

        /* ================= MOBILE STICKY BOTTOM BAR ================= */
        .mobile-sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--putih);
            border-top: 1.5px solid #edd9b9;
            box-shadow: 0 -6px 20px rgba(59, 36, 24, 0.14);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            z-index: 50;
        }

        .mobile-sticky-bar .m-info span {
            display: block;
            font-size: 11px;
            color: var(--teks-sekunder);
        }

        .mobile-sticky-bar .m-info strong {
            font-family: 'Baloo 2', cursive;
            font-size: 21px;
            color: var(--merah);
            line-height: 1.1;
        }

        .mobile-sticky-bar button {
            padding: 11px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--oranye-terang), var(--oranye));
            color: #4a2200;
            font-family: 'Baloo 2', cursive;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            white-space: nowrap;
        }

        @media (min-width: 820px) {
            .mobile-sticky-bar {
                display: none;
            }
        }

        /* ================= ALERTS & FOOTER ================= */
        .error-box {
            background: #fdecea;
            color: #b02a1e;
            border: 1px solid #f5c2bc;
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 13px;
            margin-bottom: 18px;
            font-weight: 500;
        }

        .error-box ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            color: var(--teks-sekunder);
            margin-top: 14px;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="header-inner">
            <a href="{{ route('landing') }}" class="back-link">← Kembali ke Halaman Utama</a>
            <h1 class="brand">BASRENG <span class="accent">BANDUNG</span></h1>
            <p class="tagline">Gurih, renyah, bikin nagih! ❤️ Yuk lengkapi pesanan Pre-Order kamu</p>
        </div>
    </header>

    <div class="top-strip-wrap">
        <div class="promo-banner">
            🔥 PROMO SPESIAL: Beli 3 pcs cuma Rp{{ number_format((int) ($po['price_bundle_3'] ?? 100000), 0, ',', '.') }} — Bebas Mix Semua Varian!
        </div>
    </div>

    <main class="page-container">
        <form id="orderForm" method="POST" action="{{ route('order.store') }}"
            data-price-single="{{ (int) ($po['price_single'] ?? 35000) }}"
            data-price-bundle="{{ (int) ($po['price_bundle_3'] ?? 100000) }}">
            @csrf

            @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali isianmu ya 🙏</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="checkout-grid">
                <!-- ================= KOLOM KIRI: DATA & VARIAN ================= -->
                <div class="main-column">
                    <!-- Card 1: Data Pemesan -->
                    <div class="card">
                        <div class="card-header">
                            <h3>👤 1. Data Pemesan</h3>
                            <span class="card-badge">Wajib Diisi</span>
                        </div>

                        <div class="form-row-2 form-group">
                            <div>
                                <label class="field-label" for="customer_name">Nama Lengkap *</label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" placeholder="Contoh: Nadia Rahma" required>
                            </div>

                            <div>
                                <label class="field-label" for="phone">Nomor WhatsApp *</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                                <div class="hint">Untuk konfirmasi & info pengiriman 🙌</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="field-label" for="address">Alamat Lengkap Pengiriman *</label>
                            <textarea id="address" name="address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota" required>{{ old('address') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="field-label" for="notes">Catatan Tambahan <span style="font-weight:400;color:#9a7a5c;">(opsional)</span></label>
                            <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Titip di pos satpam / ambil langsung di rumah">
                        </div>
                    </div>

                    <!-- Card 2: Pilih Varian -->
                    <div class="card">
                        <div class="card-header">
                            <h3>🌶️ 2. Pilih Varian & Jumlah</h3>
                            <span class="card-badge">{{ count($variants) }} Varian • Bisa Mix</span>
                        </div>

                        @foreach ($variants as $v)
                        @php
                        $vId = $v['id'] ?? $loop->iteration;
                        $vPrice = (int) ($v['price'] ?? ($po['price_single'] ?? 35000));
                        @endphp
                        <div class="varian">
                            <div class="swatch">
                                <img src="{{ $v['image_url'] ?? '' }}" alt="{{ $v['name'] ?? 'Varian' }}">
                                <span class="badge">{{ $v['emoji'] ?? '🌶️' }}</span>
                            </div>
                            <div class="varian-info">
                                <div class="varian-title-row">
                                    <span class="nama">{{ $v['name'] ?? 'Varian Basreng' }}</span>
                                    @if(!empty($v['spice_label']))
                                    <span class="spice-tag">{{ $v['spice_label'] }}</span>
                                    @endif
                                </div>
                                <div class="desk">{{ $v['description'] ?? '' }}</div>
                                <span class="harga-satuan">Rp{{ number_format($vPrice, 0, ',', '.') }} / pcs</span>
                            </div>
                            <div class="stepper">
                                <button type="button" class="btn-minus" aria-label="Kurangi jumlah">−</button>
                                <input
                                    type="text"
                                    class="qty-input"
                                    data-name="{{ $v['name'] ?? 'Varian Basreng' }}"
                                    data-price="{{ $vPrice }}"
                                    name="items[{{ $vId }}]"
                                    value="{{ old('items.' . $vId, 0) }}"
                                    readonly>
                                <button type="button" class="btn-plus" aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- ================= KOLOM KANAN: RINGKASAN CHECKOUT (STICKY) ================= -->
                <aside class="sidebar-column">
                    <div class="card">
                        <div class="card-header">
                            <h3>🧾 Ringkasan Pesanan</h3>
                        </div>

                        <div class="po-mini-grid">
                            <div class="po-mini-box">
                                <span>📅 Periode PO</span>
                                <strong>{{ $po['period'] }}</strong>
                            </div>
                            <div class="po-mini-box">
                                <span>📦 Estimasi Ready</span>
                                <strong>{{ $po['ready'] }}</strong>
                            </div>
                        </div>

                        <div class="summary-items" id="summaryItemsList">
                            <div class="summary-empty">Belum ada varian yang dipilih</div>
                        </div>

                        <div class="savings-pill" id="savingsBadge"></div>

                        <div class="total-box">
                            <div>
                                <div class="label">Total Pembayaran</div>
                                <div class="qty-note" id="qtyNote">0 pcs dipilih</div>
                            </div>
                            <div class="amount" id="totalAmount">Rp0</div>
                        </div>

                        <button type="submit" class="btn-submit">Lanjut ke Pembayaran 🛍️</button>

                        <div class="footer-note">
                            Bahan berkualitas 🍲 • Tanpa pengawet 🌿 • Dibuat dengan cinta 💛<br>
                            Stok PO terbatas, amankan pesananmu sekarang yaa!
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Sticky Bar Khusus Tampilan Mobile -->
            <div class="mobile-sticky-bar">
                <div class="m-info">
                    <span id="mobileQtyNote">Total (0 pcs)</span>
                    <strong id="mobileTotalAmount">Rp0</strong>
                </div>
                <button type="submit">Lanjut Bayar 🛍️</button>
            </div>
        </form>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('orderForm');
            const PRICE_SINGLE = parseInt(form.getAttribute('data-price-single'), 10) || 35000;
            const PRICE_BUNDLE_3 = parseInt(form.getAttribute('data-price-bundle'), 10) || 100000;

            function formatRupiah(n) {
                return 'Rp' + n.toLocaleString('id-ID');
            }

            function updateTotal() {
                let totalQty = 0;
                let normalPrice = 0;
                const summaryContainer = document.getElementById('summaryItemsList');
                let summaryHtml = '';

                document.querySelectorAll('.qty-input').forEach(function(el) {
                    const qty = parseInt(el.value, 10) || 0;
                    const name = el.getAttribute('data-name') || 'Varian Basreng';
                    const unitPrice = parseInt(el.getAttribute('data-price'), 10) || PRICE_SINGLE;
                    const card = el.closest('.varian');

                    if (qty > 0) {
                        totalQty += qty;
                        normalPrice += qty * unitPrice;
                        if (card) card.classList.add('is-selected');
                        summaryHtml +=
                            '<div class="summary-line">' +
                            '<span>' + name + ' <strong>(x' + qty + ')</strong></span>' +
                            '<span>' + formatRupiah(qty * unitPrice) + '</span>' +
                            '</div>';
                    } else {
                        if (card) card.classList.remove('is-selected');
                    }
                });

                if (totalQty === 0) {
                    summaryContainer.innerHTML = '<div class="summary-empty">Belum ada varian yang dipilih</div>';
                } else {
                    summaryContainer.innerHTML = summaryHtml;
                }

                const bundles = Math.floor(totalQty / 3);
                const remainder = totalQty % 3;
                const finalPrice = (bundles * PRICE_BUNDLE_3) + (remainder * PRICE_SINGLE);
                const savedAmount = Math.max(0, normalPrice - finalPrice);

                document.getElementById('totalAmount').textContent = formatRupiah(finalPrice);
                document.getElementById('mobileTotalAmount').textContent = formatRupiah(finalPrice);

                let note = totalQty + ' pcs dipilih';
                if (bundles > 0) {
                    note += ' • ' + bundles + 'x Paket Promo 🔥';
                }
                document.getElementById('qtyNote').textContent = note;
                document.getElementById('mobileQtyNote').textContent = 'Total (' + totalQty + ' pcs)';

                const savingsBadge = document.getElementById('savingsBadge');
                if (savedAmount > 0) {
                    savingsBadge.style.display = 'block';
                    savingsBadge.textContent = '🎉 Yeay! Kamu hemat ' + formatRupiah(savedAmount) + ' dari Promo 3 Pcs';
                } else {
                    savingsBadge.style.display = 'none';
                }
            }

            // Event delegation: tangkap klik tombol + dan - di mana saja dalam form
            form.addEventListener('click', function(e) {
                const plusBtn = e.target.closest('.btn-plus');
                const minusBtn = e.target.closest('.btn-minus');
                if (!plusBtn && !minusBtn) return;

                e.preventDefault();
                const stepper = (plusBtn || minusBtn).closest('.stepper');
                if (!stepper) return;

                const input = stepper.querySelector('.qty-input');
                if (!input) return;

                let val = parseInt(input.value, 10) || 0;
                val += plusBtn ? 1 : -1;
                if (val < 0) val = 0;

                input.value = val;
                updateTotal();
            });

            updateTotal();
        });
    </script>
</body>

</html>