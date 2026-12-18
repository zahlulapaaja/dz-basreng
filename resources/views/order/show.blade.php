<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan {{ $order->code }} — Basreng Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Midtrans Snap JS (Di-comment sementara)
    @if(config('midtrans.is_production'))
    <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    @else
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif
    -->

    <style>
        :root {
            --merah-tua: #7a1f1f;
            --merah: #c0392b;
            --oranye: #e67e22;
            --oranye-terang: #f39c12;
            --krem: #f6e9d7;
            --putih: #fffdf9;
            --teks: #3b2418;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #f6e9d7 0%, #f0dcbb 100%);
            color: var(--teks);
            padding: 0 0 48px;
        }

        .header {
            background: linear-gradient(135deg, var(--merah-tua), var(--merah) 60%, var(--oranye));
            color: #fff;
            padding: 26px 20px 32px;
            text-align: center;
            border-bottom-left-radius: 28px;
            border-bottom-right-radius: 28px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .18);
        }

        .brand {
            font-family: 'Baloo 2', cursive;
            font-size: 28px;
            margin: 0;
            line-height: 1.1;
        }

        .order-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .order-code {
            display: inline-block;
            background: rgba(255, 255, 255, .18);
            padding: 5px 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13.5px;
            color: #ffe4b0;
        }

        .order-status {
            display: inline-block;
            background: #fffdf9;
            color: var(--merah-tua);
            padding: 5px 14px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .save-hint {
            margin: 10px 0 0;
            font-size: 11.5px;
            color: rgba(255, 255, 255, .88);
        }

        .wrap {
            max-width: 500px;
            margin: 20px auto 0;
            padding: 0 16px;
        }

        .card {
            background: var(--putih);
            border-radius: 18px;
            padding: 18px 16px;
            margin-bottom: 16px;
            box-shadow: 0 4px 14px rgba(122, 31, 31, .08);
            border: 1px solid #f0e0c8;
        }

        .card h3 {
            margin: 0 0 12px;
            font-family: 'Baloo 2', cursive;
            font-size: 18px;
            color: var(--merah-tua);
        }

        .alert-ok {
            background: #e8f8ee;
            color: #1e6b38;
            border: 1px solid #b7e4c7;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .alert-err {
            background: #fdecea;
            color: #b02a1e;
            border: 1px solid #f5c2bc;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 13.5px;
            padding: 6px 0;
            border-bottom: 1px dashed #eedcc0;
            gap: 12px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row span:first-child {
            color: #8a6a4a;
        }

        .detail-row span:last-child {
            font-weight: 600;
            text-align: right;
        }

        .promo-note {
            font-size: 11.5px;
            color: #1e6b38;
            background: #eef9f1;
            padding: 6px 10px;
            border-radius: 8px;
            margin-top: 8px;
            font-weight: 600;
        }

        .total-highlight {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 2px solid #f0dfc2;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-highlight .lbl {
            font-weight: 700;
            font-size: 14px;
        }

        .total-highlight .val {
            font-family: 'Baloo 2', cursive;
            font-size: 24px;
            font-weight: 800;
            color: var(--merah);
        }

        .bank-box {
            background: #fff6e5;
            border: 1.5px dashed var(--oranye);
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .bank-box .bank-info {
            font-size: 13px;
            line-height: 1.4;
        }

        .bank-box .rek {
            font-family: 'Baloo 2', cursive;
            font-size: 21px;
            color: var(--merah-tua);
            font-weight: 800;
        }

        .bank-box button {
            border: none;
            background: var(--merah-tua);
            color: #fff;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            flex-shrink: 0;
        }

        .pay-opt {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border: 1.5px solid #e6d3b3;
            border-radius: 12px;
            margin-bottom: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            background: #fffaf1;
        }

        .pay-opt input {
            accent-color: var(--merah);
            width: 17px;
            height: 17px;
        }

        .pay-opt:has(input:checked) {
            border-color: var(--merah);
            background: #fff;
        }

        .proof-box {
            background: #fffaf1;
            border: 1px dashed #e0c8a4;
            border-radius: 12px;
            padding: 12px;
            margin: 10px 0 14px;
        }

        .proof-box label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--merah-tua);
        }

        .proof-box input[type=file] {
            width: 100%;
            font-size: 12.5px;
        }

        #proofPreview {
            max-width: 100%;
            max-height: 220px;
            border-radius: 12px;
            margin-top: 10px;
            display: none;
            border: 1px solid #eedcc0;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--oranye-terang), var(--oranye));
            color: #4a2200;
            font-family: 'Baloo 2', cursive;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(230, 126, 34, .35);
        }

        .btn-wa {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px;
            border-radius: 14px;
            background: #25D366;
            color: #fff;
            font-weight: 700;
            font-size: 14.5px;
            text-decoration: none;
            margin-top: 12px;
        }

        .btn-home {
            display: block;
            text-align: center;
            margin-top: 14px;
            font-size: 13px;
            color: var(--merah-tua);
            font-weight: 600;
            text-decoration: none;
        }

        .pay-history {
            background: #fffaf1;
            border: 1px solid #eedcc0;
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 10px;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .badge-paid {
            display: inline-block;
            background: #e8f8ee;
            color: #1e6b38;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 class="brand">RINCIAN PESANAN PO</h1>
        <div class="order-meta">
            <span class="order-code">{{ $order->code }}</span>
            <span class="order-status">Status: {{ str_replace('_', ' ', $order->status ?? 'baru') }}</span>
        </div>
        <p class="save-hint">Simpan kode pesanan ini untuk membuka halaman ini lagi kapan saja.</p>
    </div>

    <div class="wrap">
        @if(session('ok'))
        <div class="alert-ok">🎉 {{ session('ok') }}</div>
        @endif

        @if($errors->any())
        <div class="alert-err">{{ $errors->first() }}</div>
        @endif

        <!-- RINGKASAN PESANAN -->
        <div class="card">
            <h3>🧾 Detail Pemesan & Produk</h3>
            <div class="detail-row"><span>Nama</span><span>{{ $order->customer_name }}</span></div>
            <div class="detail-row"><span>WhatsApp</span><span>{{ $order->phone }}</span></div>
            <div class="detail-row"><span>Alamat</span><span>{{ $order->address }}</span></div>
            @if($order->notes)
            <div class="detail-row"><span>Catatan</span><span>{{ $order->notes }}</span></div>
            @endif
            <div class="detail-row"><span>Estimasi Ready</span><span>{{ $po['ready'] }}</span></div>

            <div style="height:10px"></div>

            @php $totalQty = 0; @endphp
            @foreach($order->items as $item)
            @php $totalQty += $item->qty; @endphp
            <div class="detail-row">
                <span>{{ $item->product->name ?? 'Basreng' }} x{{ $item->qty }}</span>
                <span>Rp{{ number_format($item->qty * $item->price, 0, ',', '.') }}</span>
            </div>
            @endforeach

            @if($totalQty >= 3)
            <div class="promo-note">
                🔥 Promo Bundling 3 pcs Rp100.000 otomatis diterapkan!
            </div>
            @endif

            <div class="total-highlight">
                <span class="lbl">Total Tagihan</span>
                <span class="val">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- STATUS PEMBAYARAN (UPLOAD BUKTI TRANSFER SEMENTARA) -->
        <div class="card">
            <h3>💳 Pembayaran</h3>

            @if($order->payments->isNotEmpty())
            @foreach($order->payments as $p)
            <div class="pay-history">
                <div>
                    <strong>{{ strtoupper(str_replace('midtrans_', '', $p->method)) }}</strong>
                    <div style="font-size:11.5px; color:#8a6a4a;">
                        Rp{{ number_format($p->amount, 0, ',', '.') }}
                    </div>
                </div>
                <span class="badge-paid">{{ str_replace('_', ' ', $p->status ?? 'menunggu verifikasi') }}</span>
            </div>
            @endforeach
            @endif

            @if(($order->status ?? 'baru') === 'baru')

            {{-- MIDTRANS SNAP DI-COMMENT SEMENTARA
            @if($order->snap_token)
            <div class="midtrans-box">
                <p>Bayar instan dan terverifikasi otomatis melalui <strong>QRIS, GoPay, ShopeePay, Virtual Account Bank, atau Kartu</strong>.</p>
                <button type="button" id="pay-button" class="btn-submit">
                    Bayar Sekarang (Otomatis) 💳
                </button>
            </div>
            @else
            <div class="alert-err">
                Koneksi payment gateway sedang gangguan. Silakan muat ulang halaman atau pilih COD / hubungi admin.
            </div>
            @endif
            --}}

            @php
            // Ambil nomor rekening dari setting Admin (fallback ke default)
            $bankInfo = $po['bank_info'] ?? 'BSI 7579551540 a.n. ZAHLUL FUADI';
            preg_match('/\d{8,}/', $bankInfo, $rekMatch);
            $rekOnly = $rekMatch[0] ?? '7579551540';
            @endphp

            <div class="bank-box" id="bankBox">
                <div class="bank-info">
                    Transfer sesuai total tagihan ke:<br>
                    <span class="rek" id="rekNo">{{ $rekOnly }}</span><br>
                    <span style="font-size:11.5px; color:#7c5840;">{{ $bankInfo }}</span>
                </div>
                <button type="button" id="copyBtn" onclick="copyRek()">Salin</button>
            </div>

            <form method="POST" action="{{ route('order.pay', $order->code) }}" enctype="multipart/form-data">
                @csrf

                <label class="pay-opt">
                    <input type="radio" name="method" value="transfer" checked onchange="toggleProof()">
                    🏦 Transfer Bank (Upload Bukti)
                </label>

                <label class="pay-opt">
                    <input type="radio" name="method" value="cod" onchange="toggleProof()">
                    🤝 Bayar di Tempat (COD)
                </label>

                <div class="proof-box" id="proofWrapper">
                    <label for="proof">📎 Upload Foto Bukti Transfer (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" id="proof" name="proof" accept="image/*" required>
                    <img id="proofPreview" alt="Preview bukti transfer">
                </div>

                <button type="submit" class="btn-submit" id="submitPayBtn">
                    Kirim Bukti Pembayaran ✅
                </button>
            </form>

            @else
            <p style="font-size:12.5px; color:#7c5840; margin:6px 0 0;">
                Terima kasih! Status pembayaranmu sudah tercatat. Jika ada kendala, silakan hubungi admin lewat tombol di bawah.
            </p>
            @endif

            @php
            $waNumber = preg_replace('/\D/', '', $po['wa_number'] ?? '6281234567890');
            $totalFormatted = 'Rp' . number_format($order->total, 0, ',', '.');
            $waMsg = urlencode("Halo Basreng Bandung, saya {$order->customer_name}. Mau konfirmasi pesanan {$order->code} sebesar {$totalFormatted} 🙏");
            @endphp

            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}" class="btn-wa" target="_blank" rel="noopener">
                💬 Chat Admin via WhatsApp
            </a>
        </div>

        <a href="{{ route('landing') }}" class="btn-home">← Kembali ke Halaman Utama</a>
    </div>

    <!-- Script Upload Bukti Transfer & Salin Rekening -->
    <script>
        function copyRek() {
            const no = document.getElementById('rekNo').textContent.trim();
            navigator.clipboard.writeText(no).then(() => {
                const btn = document.getElementById('copyBtn');
                btn.textContent = 'Tersalin ✓';
                setTimeout(() => btn.textContent = 'Salin', 1500);
            });
        }

        function toggleProof() {
            const method = document.querySelector('input[name="method"]:checked').value;
            const wrapper = document.getElementById('proofWrapper');
            const bankBox = document.getElementById('bankBox');
            const proofInput = document.getElementById('proof');
            const submitBtn = document.getElementById('submitPayBtn');

            if (method === 'cod') {
                wrapper.style.display = 'none';
                bankBox.style.display = 'none';
                proofInput.removeAttribute('required');
                submitBtn.textContent = 'Konfirmasi Pesanan COD 🤝';
            } else {
                wrapper.style.display = 'block';
                bankBox.style.display = 'flex';
                proofInput.setAttribute('required', 'required');
                submitBtn.textContent = 'Kirim Bukti Pembayaran ✅';
            }
        }

        const proofInput = document.getElementById('proof');
        if (proofInput) {
            proofInput.addEventListener('change', function() {
                const preview = document.getElementById('proofPreview');
                const file = this.files[0];
                if (!file) {
                    preview.style.display = 'none';
                    return;
                }
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            });
        }
    </script>

    {{-- SCRIPT MIDTRANS SNAP DI-COMMENT SEMENTARA
    @if(($order->status ?? 'baru') === 'baru' and $order->snap_token)
    <script>
        const payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function() {
            window.snap.pay('{{ $order->snap_token }}', {
    onSuccess: function(result) {
    window.location.reload();
    },
    onPending: function(result) {
    window.location.reload();
    },
    onError: function(result) {
    alert('Pembayaran gagal diproses, silakan coba lagi.');
    },
    onClose: function() {
    console.log('Popup pembayaran ditutup sebelum selesai.');
    }
    });
    });
    </script>
    @endif
    --}}
</body>

</html>