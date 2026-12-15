<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan {{ $order->code }} — Basreng Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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

        .order-code {
            display: inline-block;
            margin-top: 8px;
            background: rgba(255, 255, 255, .18);
            padding: 5px 16px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 14px;
            color: #ffe4b0;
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
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .bank-box .rek {
            font-family: 'Baloo 2', cursive;
            font-size: 21px;
            color: var(--merah-tua);
        }

        .bank-box button {
            border: none;
            background: var(--merah-tua);
            color: #fff;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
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
            margin: 10px 0 14px;
        }

        .proof-box label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .proof-box input[type=file] {
            width: 100%;
            font-size: 13px;
        }

        #proofPreview {
            max-width: 100%;
            max-height: 200px;
            border-radius: 12px;
            margin-top: 10px;
            display: none;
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
            margin-top: 10px;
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

        .badge-paid {
            display: inline-block;
            background: #e8f8ee;
            color: #1e6b38;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 class="brand">RINCIAN PESANAN PO</h1>
        <div class="order-code">{{ $order->code }}</div>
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

            @foreach($order->items as $item)
            <div class="detail-row">
                <span>{{ $item->product->name ?? 'Basreng' }} (x{{ $item->qty }})</span>
                <span>{{ $item->qty }} pcs</span>
            </div>
            @endforeach

            <div class="total-highlight">
                <span class="lbl">Total Tagihan</span>
                <span class="val">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- STATUS PEMBAYARAN / FORM KONFIRMASI -->
        <div class="card">
            <h3>💳 Pembayaran</h3>

            @if($order->payments->isNotEmpty())
            @php $latestPay = $order->payments->last(); @endphp
            <p style="font-size:13.5px; margin:0 0 8px;">
                Status: <span class="badge-paid">Sudah Konfirmasi ({{ strtoupper($latestPay->method) }})</span>
            </p>
            <p style="font-size:12.5px; color:#7c5840; margin:0;">
                Terima kasih! Bukti pembayaranmu sudah kami terima dan sedang dicek admin.
            </p>
            @else
            <div class="bank-box">
                <div>
                    Transfer ke <b>BSI</b><br>
                    <span class="rek" id="rekNo">7579551540</span><br>
                    <span style="font-size:11.5px;color:#8a6a4a;">a.n. ZAHLUL FUADI</span>
                </div>
                <button type="button" id="copyBtn" onclick="copyRek()">Salin</button>
            </div>

            <form method="POST" action="{{ route('order.pay', $order->code) }}" enctype="multipart/form-data">
                @csrf

                <label class="pay-opt">
                    <input type="radio" name="method" value="transfer" checked onchange="toggleProof()">
                    🏦 Transfer Bank (BSI)
                </label>

                <label class="pay-opt">
                    <input type="radio" name="method" value="qris" onchange="toggleProof()">
                    📱 QRIS
                </label>

                <label class="pay-opt">
                    <input type="radio" name="method" value="cod" onchange="toggleProof()">
                    🤝 COD / Bayar di Tempat
                </label>

                <div class="proof-box" id="proofWrapper">
                    <label for="proof">📎 Upload Bukti Pembayaran (JPG/PNG, maks 2MB)</label>
                    <input type="file" id="proof" name="proof" accept="image/*">
                    <img id="proofPreview" alt="Preview bukti bayar">
                </div>

                <button type="submit" class="btn-submit">Konfirmasi Pembayaran ✅</button>
            </form>
            @endif

            @php
            $waNumber = '6281234567890'; // Ganti nomor WA admin di sini
            $totalFormatted = 'Rp' . number_format($order->total, 0, ',', '.');
            $waMsg = urlencode("Halo Basreng Bandung, saya {$order->customer_name}. Mau konfirmasi pesanan {$order->code} sebesar {$totalFormatted} 🙏");
            @endphp

            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}" class="btn-wa" target="_blank" rel="noopener">
                💬 Chat Admin via WhatsApp
            </a>
        </div>

        <a href="{{ route('landing') }}" class="btn-home">← Kembali ke Halaman Utama</a>
    </div>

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
            wrapper.style.display = (method === 'cod') ? 'none' : 'block';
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
</body>

</html>