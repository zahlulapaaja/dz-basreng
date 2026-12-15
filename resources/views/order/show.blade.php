<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pesanan {{ $order->code }}</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50">
<div class="max-w-lg mx-auto p-4 space-y-3">
    <h1 class="text-xl font-bold">Pesanan {{ $order->code }}</h1>
    <p>Status: <b>{{ $order->status }}</b></p>
    <p class="text-sm text-gray-600">Simpan kode pesanan ini untuk membuka halaman ini lagi.</p>

    @if(session('ok'))
        <div class="text-green-700">{{ session('ok') }}</div>
    @endif
    @if($errors->any())
        <div class="text-red-600">{{ $errors->first() }}</div>
    @endif

    <div class="bg-white p-3 rounded">
        @foreach($order->items as $i)
            <div class="flex justify-between">
                <span>{{ $i->product->name }} x{{ $i->qty }}</span>
                <span>Rp {{ number_format($i->qty * $i->price, 0, ',', '.') }}</span>
            </div>
        @endforeach
        <hr class="my-2">
        <div class="flex justify-between font-bold">
            <span>Total</span>
            <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>
    </div>

    @foreach($order->payments as $p)
        <div class="text-sm">Pembayaran {{ $p->method }}: <b>{{ $p->status }}</b></div>
    @endforeach

    @if($order->status === 'baru')
        <form method="POST" action="{{ route('order.pay', $order->code) }}"
              enctype="multipart/form-data" class="bg-white p-3 rounded space-y-2">
            @csrf
            <p>Transfer ke: <b>{{ config('admin.bank_info') }}</b></p>
            <select name="method" class="w-full border rounded p-2">
                <option value="transfer">Transfer Bank</option>
                <option value="qris">QRIS</option>
                <option value="cod">Bayar di Tempat (COD)</option>
            </select>
            <input type="file" name="proof" accept="image/*">
            <button class="w-full bg-orange-600 text-white p-2 rounded">Kirim Pembayaran</button>
        </form>
    @endif
</div>
</body>
</html>
