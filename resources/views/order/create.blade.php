<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PO Basreng Bandung</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50">
<form method="POST" action="{{ route('order.store') }}" class="max-w-lg mx-auto p-4 space-y-3">
    @csrf
    <h1 class="text-2xl font-bold">PO Basreng Bandung</h1>

    @if($errors->any())
        <div class="text-red-600">{{ $errors->first() }}</div>
    @endif

    @foreach($products as $p)
        <div class="flex items-center justify-between bg-white p-3 rounded">
            <div>
                {{ $p->name }}<br>
                <small>Rp {{ number_format($p->price, 0, ',', '.') }}</small>
            </div>
            <input type="number" min="0" value="{{ old('items.'.$p->id, 0) }}"
                   name="items[{{ $p->id }}]" class="w-20 border rounded p-1">
        </div>
    @endforeach

    <input name="customer_name" value="{{ old('customer_name') }}" placeholder="Nama"
           class="w-full border rounded p-2" required>
    <input name="phone" value="{{ old('phone') }}" placeholder="No. WhatsApp"
           class="w-full border rounded p-2" required>
    <textarea name="address" placeholder="Alamat pengiriman"
              class="w-full border rounded p-2" required>{{ old('address') }}</textarea>
    <textarea name="notes" placeholder="Catatan (opsional)"
              class="w-full border rounded p-2">{{ old('notes') }}</textarea>

    <button class="w-full bg-orange-600 text-white p-3 rounded">Pesan Sekarang</button>
</form>
</body>
</html>
