<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Segera Hadir — Basreng Bandung</title>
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
            --krem-gelap: #efd9b4;
            --wa-green: #25D366;
            --wa-dark: #1ebe5d;
            --putih: #fffdf9;
            --teks: #3b2418;
            --teks-sekunder: #7c5840;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #f6e9d7 0%, #efd8b4 100%);
            color: var(--teks);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-x: hidden;
        }

        /* Header Strip */
        .top-banner {
            background: linear-gradient(135deg, var(--merah-tua) 0%, var(--merah) 60%, var(--oranye) 100%);
            color: #ffe4b0;
            text-align: center;
            font-size: 12.5px;
            font-weight: 600;
            padding: 10px 16px;
            letter-spacing: 0.4px;
            box-shadow: 0 4px 12px rgba(122, 31, 31, 0.15);
        }

        /* Main Container */
        .main-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 20px;
            position: relative;
        }

        .card {
            max-width: 580px;
            width: 100%;
            background: var(--putih);
            border-radius: 30px;
            padding: 40px 28px 36px;
            text-align: center;
            border: 1.5px solid #edd9b9;
            box-shadow: 0 14px 36px rgba(122, 31, 31, 0.12);
            position: relative;
            overflow: hidden;
        }

        .card::before,
        .card::after {
            content: "🌶️";
            position: absolute;
            font-size: 46px;
            opacity: 0.14;
            pointer-events: none;
        }

        .card::before {
            top: 14px;
            left: 16px;
            transform: rotate(-18deg);
        }

        .card::after {
            bottom: 14px;
            right: 16px;
            transform: rotate(18deg);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff3dc;
            border: 1.5px dashed var(--oranye);
            color: var(--merah-tua);
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--merah);
            animation: pulse 1.4s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.45);
                opacity: 0.5;
            }
        }

        .brand {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(36px, 7vw, 48px);
            line-height: 1.05;
            color: var(--merah-tua);
            margin: 0 0 8px;
        }

        .brand span {
            color: var(--oranye);
        }

        .headline {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(20px, 4vw, 24px);
            color: var(--merah);
            margin: 0 0 12px;
            line-height: 1.25;
        }

        .desc {
            font-size: 14.5px;
            color: var(--teks-sekunder);
            max-width: 460px;
            margin: 0 auto 24px;
            line-height: 1.65;
        }

        /* Varian Preview Chips */
        .varian-pills {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin-bottom: 26px;
        }

        .v-chip {
            background: #fff7e8;
            border: 1px solid #efd8b4;
            color: var(--teks);
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 13px;
            border-radius: 12px;
        }

        /* Promo Teaser Box */
        .teaser-box {
            background: linear-gradient(135deg, var(--merah-tua), var(--merah) 65%, var(--oranye));
            color: #fff;
            border-radius: 20px;
            padding: 20px 18px;
            margin-bottom: 24px;
            box-shadow: 0 8px 20px rgba(122, 31, 31, 0.2);
        }

        .teaser-box .tag {
            font-size: 11.5px;
            font-weight: 600;
            color: #ffe4b0;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 4px;
        }

        .teaser-box .promo-text {
            font-family: 'Baloo 2', cursive;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.25;
            margin: 0;
        }

        /* CTA WhatsApp */
        .cta-note {
            font-size: 13px;
            font-weight: 600;
            color: var(--teks);
            margin: 0 0 12px;
        }

        .btn-wa {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            max-width: 340px;
            background: var(--wa-green);
            color: #fff;
            font-family: 'Baloo 2', cursive;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.4px;
            padding: 14px 24px;
            border-radius: 16px;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.32);
            transition: transform 0.15s ease, background 0.15s ease;
        }

        .btn-wa:hover {
            background: var(--wa-dark);
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            padding: 16px 20px 26px;
            font-size: 12px;
            color: #8a6a4a;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <div class="top-banner">
        🔥 GURIH • RENYAH • BIKIN NAGIH — KHAS BANDUNG
    </div>

    <main class="main-wrap">
        <div class="card">
            <div class="status-pill">
                <span class="dot"></span>
                <span>Coming Soon • Batch PO Baru</span>
            </div>

            <h1 class="brand">BASRENG <span>BANDUNG</span></h1>
            <h2 class="headline">Sesuatu yang Renyah & Pedas Segera Hadir!</h2>

            <p class="desc">
                Kami sedang menyiapkan batch produksi terbaru dengan bumbu rempah melimpah dan irisan daun jeruk segar. Siap-siap amankan slot Pre-Order sebelum kehabisan!
            </p>

            <div class="varian-pills">
                <span class="v-chip">🤍 Original Daun Jeruk</span>
                <span class="v-chip">❤️ Pedas Asin</span>
                <span class="v-chip">🧡 Pedas Manis</span>
            </div>

            <div class="teaser-box">
                <div class="tag">Sneak Peek Harga PO</div>
                <p class="promo-text">Satuan Rp35rb • Paket 3 Pcs Cuma Rp100rb!</p>
            </div>

            <p class="cta-note">Mau dikabari duluan pas PO resmi dibuka?</p>

            @php
            $waNumber = '628979846945'; // Ganti dengan nomor WhatsApp admin
            $waMessage = urlencode("Halo Basreng Bandung! Tolong kabari saya ya kalau Pre-Order batch terbaru sudah dibuka 🙏🌶️");
            @endphp

            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" class="btn-wa" target="_blank" rel="noopener">
                <span>💬</span> KABARI VIA WHATSAPP
            </a>
        </div>
    </main>

    <footer>
        Bahan berkualitas 🍲 • Tanpa pengawet 🌿 • Dibuat dengan cinta 💛<br>
        © {{ date('Y') }} Basreng Bandung
    </footer>

</body>

</html>