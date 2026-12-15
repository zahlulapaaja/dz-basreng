<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin PO</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-4">
<h1 class="text-xl font-bold mb-3">Daftar Pesanan</h1>

<form method="GET" class="mb-3">
    <select name="status" onchange="this.form.submit()" class="border rounded p-1">
        <option value="">Semua status</option>
        @foreach(['baru','dibayar','diproses','dikirim','selesai','batal'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
        @endforeach
    </select>
</form>

<div class="overflow-x-auto">
<table class="w-full text-sm border">
    <tr class="bg-gray-100">
        <th class="p-2 text-left">Kode</th>
        <th class="p-2 text-left">Pembeli</th>
        <th class="p-2 text-left">Total</th>
        <th class="p-2 text-left">Status</th>
        <th class="p-2 text-left">Pembayaran</th>
    </tr>
    @foreach($orders as $o)
        <tr class="border-t align-top">
            <td class="p-2">{{ $o->code }}</td>
            <td class="p-2">{{ $o->customer_name }}<br>{{ $o->phone }}<br>
                <small>{{ $o->address }}</small></td>
            <td class="p-2">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td class="p-2">
                <form method="POST" action="{{ route('admin.status', $o) }}">
                    @csrf
                    <select name="status" onchange="this.form.submit()" class="border rounded p-1">
                        @foreach(['baru','dibayar','diproses','dikirim','selesai','batal'] as $s)
                            <option @selected($o->status === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </form>
            </td>
            <td class="p-2">
                @foreach($o->payments as $p)
                    <div>
                        {{ $p->method }} - {{ $p->status }}
                        @if($p->proof_path)
                            <a class="text-blue-600" target="_blank"
                               href="{{ asset('storage/'.$p->proof_path) }}">bukti</a>
                        @endif
                        @if($p->status === 'pending')
                            <form method="POST" action="{{ route('admin.verify', $p) }}" class="inline">
                                @csrf <button title="Verifikasi">✔</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reject', $p) }}" class="inline">
                                @csrf <button title="Tolak">✘</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </td>
        </tr>
    @endforeach
</table>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
</body>
</html>
