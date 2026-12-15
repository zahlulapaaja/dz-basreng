<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basreng Bandung — Gurih, Renyah, Bikin Nagih!</title>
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
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #f6e9d7 0%, #f0dcbb 100%);
            color: var(--teks);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Alert Toast */
        .alert-bar {
            max-width: 680px;
            margin: 16px auto 0;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 13.5px;
            font-weight: 600;
            text-align: center;
        }

        .alert-ok {
            background: #e8f8ee;
            color: #1e6b38;
            border: 1px solid #b7e4c7;
        }

        .alert-err {
            background: #fdecea;
            color: #b02a1e;
            border: 1px solid #f5c2bc;
        }

        /* 1. HERO SECTION */
        .hero {
            background: linear-gradient(135deg, var(--merah-tua) 0%, var(--merah) 58%, var(--oranye) 100%);
            color: #fff;
            padding: 44px 20px 64px;
            border-bottom-left-radius: 36px;
            border-bottom-right-radius: 36px;
            box-shadow: 0 10px 28px rgba(122, 31, 31, 0.25);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .hero::before,
        .hero::after {
            content: "🌶️";
            position: absolute;
            font-size: 64px;
            opacity: 0.16;
            pointer-events: none;
        }

        .hero::before {
            top: 14px;
            left: 18px;
            transform: rotate(-18deg);
        }

        .hero::after {
            bottom: 18px;
            right: 20px;
            transform: rotate(18deg);
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 228, 176, 0.45);
            color: #ffe4b0;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .hero-title {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(36px, 6vw, 54px);
            line-height: 1.08;
            margin: 0 auto 12px;
            max-width: 720px;
            text-shadow: 0 4px 0 rgba(0, 0, 0, 0.16);
        }

        .hero-title .accent {
            color: #ffe4b0;
        }

        .hero-subtitle {
            max-width: 580px;
            margin: 0 auto 26px;
            font-size: 15.5px;
            opacity: 0.95;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--oranye-terang), #f7b731);
            color: #4a2200;
            font-family: 'Baloo 2', cursive;
            font-size: 18px;
            font-weight: 800;
            padding: 13px 28px;
            border-radius: 16px;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
            transition: transform 0.15s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            font-size: 14.5px;
            font-weight: 600;
            padding: 13px 22px;
            border-radius: 16px;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        .floating-promo {
            max-width: 680px;
            margin: -24px auto 0;
            background: var(--oranye-terang);
            color: #5b2b00;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            padding: 12px 20px;
            border-radius: 16px;
            box-shadow: 0 8px 18px rgba(122, 31, 31, 0.18);
            position: relative;
            z-index: 5;
        }

        section {
            padding: 52px 0 12px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .section-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--merah);
            background: #fff4e2;
            border: 1px solid #eccfa3;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        .section-title {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(26px, 4vw, 34px);
            color: var(--merah-tua);
            margin: 0 0 6px;
            line-height: 1.15;
        }

        .section-desc {
            color: var(--teks-sekunder);
            font-size: 14.5px;
            max-width: 560px;
            margin: 0 auto;
        }

        /* 2. KENALAN DENGAN PRODUK */
        .about-card {
            background: var(--putih);
            border-radius: 24px;
            padding: 28px 24px;
            border: 1px solid #edd9b9;
            box-shadow: 0 6px 20px rgba(122, 31, 31, 0.07);
        }

        .about-lead {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 24px;
            font-size: 15px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
        }

        .feature-item {
            background: #fff8ec;
            border: 1px solid #f0dfc2;
            border-radius: 16px;
            padding: 18px 16px;
            text-align: center;
        }

        .feature-icon {
            font-size: 30px;
            margin-bottom: 8px;
            display: block;
        }

        .feature-item h3 {
            font-family: 'Baloo 2', cursive;
            font-size: 17px;
            color: var(--merah-tua);
            margin: 0 0 4px;
        }

        .feature-item p {
            margin: 0;
            font-size: 13px;
            color: var(--teks-sekunder);
        }

        /* 3. VARIAN PRODUK */
        .variants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .variant-card {
            background: var(--putih);
            border-radius: 22px;
            overflow: hidden;
            border: 1.5px solid #edd9b9;
            box-shadow: 0 6px 18px rgba(122, 31, 31, 0.08);
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease;
        }

        .variant-card:hover {
            transform: translateY(-4px);
        }

        .variant-img-wrap {
            position: relative;
            height: 210px;
            background: #f3e1c3;
            overflow: hidden;
        }

        .variant-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .variant-pill {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(255, 253, 249, 0.94);
            color: var(--merah-tua);
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 999px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.14);
        }

        .variant-body {
            padding: 18px 20px 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .variant-body h3 {
            font-family: 'Baloo 2', cursive;
            font-size: 21px;
            color: var(--merah-tua);
            margin: 0 0 6px;
        }

        .variant-body p {
            font-size: 13.5px;
            color: var(--teks-sekunder);
            margin: 0 0 14px;
            flex: 1;
        }

        .spice-meter {
            font-size: 12px;
            font-weight: 600;
            color: var(--merah);
            background: #fff3e6;
            padding: 6px 12px;
            border-radius: 10px;
            display: inline-block;
            align-self: flex-start;
        }

        /* 4. HARGA & PAKET PROMO */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            max-width: 760px;
            margin: 0 auto;
        }

        .price-card {
            background: var(--putih);
            border-radius: 22px;
            padding: 26px 24px;
            border: 1.5px solid #edd9b9;
            box-shadow: 0 6px 18px rgba(122, 31, 31, 0.08);
            position: relative;
            text-align: center;
        }

        .price-card.featured {
            background: linear-gradient(180deg, #fffdf9 0%, #fff4df 100%);
            border: 2.5px solid var(--oranye);
            box-shadow: 0 10px 26px rgba(230, 126, 34, 0.22);
        }

        .best-badge {
            position: absolute;
            top: -13px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, var(--merah), var(--oranye));
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 16px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .price-name {
            font-family: 'Baloo 2', cursive;
            font-size: 21px;
            color: var(--merah-tua);
            margin: 4px 0;
        }

        .price-amount {
            font-family: 'Baloo 2', cursive;
            font-size: 38px;
            font-weight: 800;
            color: var(--merah);
            line-height: 1.1;
            margin: 8px 0;
        }

        .price-amount span {
            font-size: 14px;
            font-weight: 500;
            color: var(--teks-sekunder);
        }

        .price-strike {
            font-size: 13px;
            color: #9e7e63;
            text-decoration: line-through;
            margin-bottom: 10px;
            display: block;
        }

        .price-list {
            list-style: none;
            padding: 0;
            margin: 14px 0 20px;
            text-align: left;
            font-size: 13.5px;
        }

        .price-list li {
            padding: 5px 0;
            border-bottom: 1px dashed #eedcc0;
        }

        .price-list li:last-child {
            border-bottom: none;
        }

        .btn-card-order {
            display: block;
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            background: var(--merah-tua);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }

        .price-card.featured .btn-card-order {
            background: linear-gradient(135deg, var(--oranye-terang), var(--oranye));
            color: #4a2200;
        }

        /* 5. INFORMASI PRE-ORDER */
        .po-box {
            background: var(--putih);
            border: 2px dashed var(--merah);
            border-radius: 24px;
            padding: 26px 22px;
            max-width: 760px;
            margin: 0 auto;
            box-shadow: 0 6px 18px rgba(122, 31, 31, 0.08);
        }

        .po-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-top: 16px;
        }

        .po-stat {
            background: #fff7e8;
            border: 1px solid #efd8b4;
            border-radius: 16px;
            padding: 16px 14px;
            text-align: center;
        }

        .po-stat .label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #8a5a3a;
            margin-bottom: 4px;
        }

        .po-stat .value {
            font-family: 'Baloo 2', cursive;
            font-size: 20px;
            font-weight: 700;
            color: var(--merah-tua);
        }

        .po-note {
            text-align: center;
            font-size: 13px;
            color: var(--teks-sekunder);
            margin: 16px 0 0;
        }

        .admin-trigger-wrap {
            text-align: right;
            margin-top: 12px;
        }

        .btn-admin-edit {
            background: transparent;
            border: 1px solid #dfc6a2;
            color: #8a6a4a;
            font-size: 11.5px;
            padding: 4px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .btn-admin-edit:hover {
            background: #f6e9d7;
            color: var(--merah-tua);
        }

        /* 6. TESTIMONI */
        .testi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .testi-card {
            background: var(--putih);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid #edd9b9;
            box-shadow: 0 5px 15px rgba(122, 31, 31, 0.06);
        }

        .stars {
            color: #f39c12;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .testi-text {
            font-size: 13.5px;
            font-style: italic;
            margin: 0 0 14px;
        }

        .testi-author {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--merah), var(--oranye));
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .author-name {
            font-weight: 700;
            font-size: 13.5px;
            color: var(--merah-tua);
            line-height: 1.2;
        }

        .author-tag {
            font-size: 11.5px;
            color: #8a6a4a;
        }

        /* 7. FAQ (HIDDEN BY DEFAULT) */
        #faq-section {
            display: none;
        }

        .faq-list {
            max-width: 720px;
            margin: 0 auto;
        }

        details.faq-item {
            background: var(--putih);
            border: 1px solid #edd9b9;
            border-radius: 16px;
            padding: 15px 18px;
            margin-bottom: 12px;
        }

        details.faq-item summary {
            font-weight: 700;
            font-size: 14.5px;
            color: var(--merah-tua);
            cursor: pointer;
        }

        details.faq-item p {
            margin: 10px 0 0;
            font-size: 13.5px;
            color: var(--teks-sekunder);
        }

        /* 8. FINAL CTA */
        .final-cta-section {
            padding: 52px 0 60px;
        }

        .final-cta-box {
            background: linear-gradient(135deg, var(--merah-tua), var(--merah) 65%, var(--oranye));
            color: #fff;
            border-radius: 28px;
            padding: 40px 24px;
            text-align: center;
            box-shadow: 0 12px 30px rgba(122, 31, 31, 0.28);
        }

        .final-cta-box h2 {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(26px, 4.5vw, 36px);
            margin: 0 0 10px;
            line-height: 1.15;
        }

        .final-cta-box p {
            max-width: 520px;
            margin: 0 auto 24px;
            font-size: 15px;
            opacity: 0.95;
        }

        .cta-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .btn-wa-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--wa-green);
            color: #fff;
            font-family: 'Baloo 2', cursive;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.5px;
            padding: 15px 32px;
            border-radius: 16px;
            text-decoration: none;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25);
            transition: transform 0.15s ease, background 0.15s ease;
        }

        .btn-wa-cta:hover {
            background: var(--wa-dark);
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            padding: 0 20px 32px;
            font-size: 12.5px;
            color: #8a6a4a;
        }

        /* MODAL ADMIN */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(59, 36, 24, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 100;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-card {
            background: var(--putih);
            border-radius: 20px;
            padding: 24px;
            max-width: 420px;
            width: 100%;
        }

        .modal-card h3 {
            font-family: 'Baloo 2', cursive;
            color: var(--merah-tua);
            margin: 0 0 12px;
            font-size: 20px;
        }

        .modal-card label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            margin: 10px 0 4px;
        }

        .modal-card input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1.5px solid #e6d3b3;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .modal-actions button {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .btn-save {
            background: var(--merah-tua);
            color: #fff;
        }

        .btn-cancel {
            background: #efe0c6;
            color: var(--teks);
        }
    </style>
</head>

<body>

    <!-- 1. HERO SECTION -->
    <header class="hero">
        <div class="container">
            <div class="hero-badge">🔥 FRESH MADE BY ORDER • KHAS BANDUNG</div>
            <h1 class="hero-title">BASRENG <span class="accent">BANDUNG</span></h1>
            <p class="hero-subtitle">
                Gurih, renyah, bikin nagih! Dibuat dari bakso ikan pilihan yang diiris tipis, digoreng garing sempurna, dan dilumuri bumbu rempah melimpah.
            </p>
            <div class="hero-actions">
                <a href="{{ route('order.create') }}" class="btn-primary">Ikut Pre-Order Sekarang 🛍️</a>
                <a href="#varian" class="btn-secondary">Lihat 3 Varian Rasa</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="floating-promo">
            🎉 PROMO SPESIAL PO: Beli 3 pcs cuma Rp100.000 — Bebas Mix Varian!
        </div>

        @if(session('ok'))
        <div class="alert-bar alert-ok">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
        <div class="alert-bar alert-err">{{ $errors->first() }}</div>
        @endif
    </div>

    <!-- 2. KENALAN DENGAN PRODUK -->
    <section id="tentang">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Kenalan Yuk</span>
                <h2 class="section-title">Kenapa Basreng Kami Beda?</h2>
            </div>
            <div class="about-card">
                <p class="about-lead">
                    Bukan sekadar camilan pedas biasa. <strong>Basreng Bandung</strong> kami diracik dengan takaran bumbu khas rumahan yang meresap sampai ke gigitan terakhir—pas banget buat teman nugas, kerja, nonton, atau stok camilan di rumah!
                </p>
                <div class="features-grid">
                    <div class="feature-item">
                        <span class="feature-icon">💥</span>
                        <h3>Renyah & Kriuk</h3>
                        <p>Digoreng dengan teknik khusus sehingga teksturnya garing, renyah, dan tidak keras di gigi.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🌿</span>
                        <h3>Tanpa Pengawet</h3>
                        <p>Menggunakan bahan baku segar berkualitas dan rempah asli tanpa pengawet buatan.</p>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🍲</span>
                        <h3>Bumbu Melimpah</h3>
                        <p>Taburan cabai, bawang, dan irisan daun jeruk wangi yang royal di setiap kemasan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. VARIAN PRODUK -->
    <section id="varian">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">3 Pilihan Rasa Favorit</span>
                <h2 class="section-title">Pilih Varian Jagoanmu</h2>
                <p class="section-desc">Semua varian bisa di-mix dalam satu paket promo. Mana tim kamu?</p>
            </div>

            <div class="variants-grid">
                <div class="variant-card">
                    <div class="variant-img-wrap">
                        <img src="https://drive.google.com/thumbnail?id=1miW0xaxz5OOyvuXGDddAL_PcZggqte_Z&sz=w600" alt="Original Daun Jeruk">
                        <span class="variant-pill">🤍 Gurih Wangi</span>
                    </div>
                    <div class="variant-body">
                        <h3>Original Daun Jeruk</h3>
                        <p>Gurih asin yang pas berpadu dengan aroma segar irisan daun jeruk pilihan. Cocok untuk semua usia dan pecinta gurih murni.</p>
                        <span class="spice-meter">Level Pedas: Tidak Pedas (0/5)</span>
                    </div>
                </div>

                <div class="variant-card">
                    <div class="variant-img-wrap">
                        <img src="https://drive.google.com/thumbnail?id=16unJ4kTNcgIQFfHq3_iRflJuluffD_74&sz=w600" alt="Pedas Asin">
                        <span class="variant-pill">❤️ Best Seller</span>
                    </div>
                    <div class="variant-body">
                        <h3>Pedas Asin</h3>
                        <p>Perpaduan pedas nampol dan gurih asin yang bikin susah berhenti ngunyah. Favorit utama buat kamu pemburu sensasi pedas!</p>
                        <span class="spice-meter">Level Pedas: Pedas Nampol (4/5)</span>
                    </div>
                </div>

                <div class="variant-card">
                    <div class="variant-img-wrap">
                        <img src="https://drive.google.com/thumbnail?id=1yngRj4mAOrwc7JETCwMOfbrEA4liHcve&sz=w600" alt="Pedas Manis">
                        <span class="variant-pill">🧡 Bikin Rindu</span>
                    </div>
                    <div class="variant-body">
                        <h3>Pedas Manis</h3>
                        <p>Manis karamel bumbu pedas yang balance dan legit. Pedasnya ramah di lidah dengan aftertaste gurih yang bikin rindu.</p>
                        <span class="spice-meter">Level Pedas: Pedas Manis Pas (3/5)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. HARGA DAN PAKET PROMO -->
    <section id="harga">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Harga & Promo</span>
                <h2 class="section-title">Ambil Paket Lebih Hemat!</h2>
                <p class="section-desc">Beli banyak jauh lebih hemat dan bebas campur varian rasa sesukamu.</p>
            </div>

            <div class="pricing-grid">
                <div class="price-card">
                    <div class="price-name">Paket Satuan</div>
                    <div class="price-amount">Rp35.000 <span>/ pcs</span></div>
                    <span class="price-strike" style="visibility:hidden;">-</span>
                    <ul class="price-list">
                        <li>✅ 1 Pouch Basreng Bandung</li>
                        <li>✅ Bebas pilih 1 varian rasa</li>
                        <li>✅ Kemasan standing pouch higienis</li>
                    </ul>
                    <a href="{{ route('order.create') }}" class="btn-card-order">Pesan Satuan</a>
                </div>

                <div class="price-card featured">
                    <div class="best-badge">🔥 PALING LARIS • HEMAT Rp5.000</div>
                    <div class="price-name">Paket Bundling 3 Pcs</div>
                    <div class="price-amount">Rp100.000 <span>/ 3 pcs</span></div>
                    <span class="price-strike">Harga normal Rp105.000</span>
                    <ul class="price-list">
                        <li>✅ 3 Pouch Basreng Bandung</li>
                        <li>✅ <strong>Bebas Mix</strong> semua varian rasa</li>
                        <li>✅ Otomatis terhitung saat checkout</li>
                    </ul>
                    <a href="{{ route('order.create') }}" class="btn-card-order">Ambil Promo 3 Pcs</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. INFORMASI PRE-ORDER (EDITABLE ADMIN KE SERVER) -->
    <section id="info-po">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Jadwal Batch Ini</span>
                <h2 class="section-title">Informasi Pre-Order</h2>
            </div>

            <div class="po-box">
                <div class="po-grid">
                    <div class="po-stat">
                        <span class="label">📅 Periode Buka PO</span>
                        <div class="value">{{ $po['period'] }}</div>
                    </div>
                    <div class="po-stat">
                        <span class="label">📦 Estimasi Ready / Kirim</span>
                        <div class="value">{{ $po['ready'] }}</div>
                    </div>
                    <div class="po-stat">
                        <span class="label">🔥 Status Kuota Batch</span>
                        <div class="value">{{ $po['quota'] }}</div>
                    </div>
                </div>
                <p class="po-note">{{ $po['note'] }}</p>

                <div class="admin-trigger-wrap">
                    <button type="button" class="btn-admin-edit" onclick="document.getElementById('adminModal').classList.add('show')">
                        ⚙️ Edit Jadwal PO (Admin)
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. TESTIMONI PELANGGAN -->
    <section id="testimoni">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Kata Mereka</span>
                <h2 class="section-title">Sudah Banyak yang Ketagihan!</h2>
            </div>

            <div class="testi-grid">
                <div class="testi-card">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Serius ini basrengnya renyah banget, nggak keras sama sekali! Bumbu pedas asinnya melimpah dan daun jeruknya wangi pol. Langsung repeat order paket 3!"</p>
                    <div class="testi-author">
                        <div class="avatar">N</div>
                        <div>
                            <div class="author-name">Nadia R.</div>
                            <div class="author-tag">Order Paket 3 Pcs</div>
                        </div>
                    </div>
                </div>

                <div class="testi-card">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Yang Pedas Manis juara sih, rasanya nagih banget buat temen kerja depan laptop. Baru dibuka sebentar langsung ludes rebutan sama orang rumah."</p>
                    <div class="testi-author">
                        <div class="avatar">R</div>
                        <div>
                            <div class="author-name">Rizky Pratama</div>
                            <div class="author-tag">Repeat Customer</div>
                        </div>
                    </div>
                </div>

                <div class="testi-card">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Original daun jeruknya gurih bersih, nggak bikin enek minyak. Anak-anak di rumah juga suka banget. Worth it banget ikut PO-nya!"</p>
                    <div class="testi-author">
                        <div class="avatar">S</div>
                        <div>
                            <div class="author-name">Sari Wulandari</div>
                            <div class="author-tag">Order Mix Varian</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FAQ (HIDDEN DULU SESUAI REQUEST) -->
    <section id="faq-section" aria-hidden="true">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">FAQ</span>
                <h2 class="section-title">Pertanyaan Umum</h2>
            </div>
            <div class="faq-list">
                <details class="faq-item">
                    <summary>Berapa lama masa simpan Basreng Bandung?</summary>
                    <p>Dapat bertahan hingga 1–2 bulan dalam kemasan tertutup rapat di suhu ruang yang sejuk dan kering.</p>
                </details>
                <details class="faq-item">
                    <summary>Apakah Paket Promo Rp100.000 boleh campur rasa?</summary>
                    <p>Boleh banget! Kamu bebas mix 3 varian (Original Daun Jeruk, Pedas Asin, Pedas Manis) sesuai selera.</p>
                </details>
                <details class="faq-item">
                    <summary>Bagaimana cara pembayarannya?</summary>
                    <p>Pembayaran bisa melalui transfer bank (BSI), QRIS, atau COD.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- 8. FINAL CALL TO ACTION -->
    <section class="final-cta-section" id="order">
        <div class="container">
            <div class="final-cta-box">
                <h2>Jangan sampai kehabisan! Yuk, amankan pesananmu sekarang.</h2>
                <p>Kuota setiap batch Pre-Order terbatas supaya kualitas gorengan dan bumbunya tetap terjaga. Pesan sekarang lewat WhatsApp atau isi form order langsung!</p>
                <div class="cta-group">
                    @php
                    $waNumber = '6281234567890'; // Ganti nomor WA admin di sini
                    $waText = urlencode("Halo Basreng Bandung! Saya mau ikut Pre-Order ({$po['period']}).\n\nDetail Pesanan:\n- Original Daun Jeruk: ... pcs\n- Pedas Asin: ... pcs\n- Pedas Manis: ... pcs\n\nNama: \nAlamat: ");
                    @endphp
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" class="btn-wa-cta" target="_blank" rel="noopener">
                        <span>💬</span> ORDER VIA WHATSAPP
                    </a>
                    <a href="{{ route('order.create') }}" class="btn-primary">
                        Form Order Otomatis 🛍️
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        Bahan berkualitas 🍲 • Tanpa pengawet 🌿 • Dibuat dengan cinta 💛<br>
        © {{ date('Y') }} Basreng Bandung
    </footer>

    <!-- MODAL ADMIN EDIT PO (POST KE LARAVEL) -->
    <div class="modal-overlay" id="adminModal">
        <form class="modal-card" method="POST" action="{{ route('po.update') }}">
            @csrf
            <h3>⚙️ Pengaturan Jadwal Pre-Order</h3>

            <label for="pin">PIN Admin (Default: 1234)</label>
            <input type="password" id="pin" name="pin" placeholder="Masukkan PIN admin" required>

            <label for="period">Periode PO</label>
            <input type="text" id="period" name="period" value="{{ $po['period'] }}" required>

            <label for="ready">Estimasi Ready</label>
            <input type="text" id="ready" name="ready" value="{{ $po['ready'] }}" required>

            <label for="quota">Status Kuota</label>
            <input type="text" id="quota" name="quota" value="{{ $po['quota'] }}" required>

            <label for="note">Catatan Tambahan</label>
            <input type="text" id="note" name="note" value="{{ $po['note'] }}">

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="document.getElementById('adminModal').classList.remove('show')">Batal</button>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>

</html>