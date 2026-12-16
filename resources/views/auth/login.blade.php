<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Basreng Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-orange-100 via-amber-50 to-red-100 flex items-center justify-center p-4 text-stone-800">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-orange-200/80 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-red-900 via-red-800 to-orange-700 px-6 py-7 text-center text-white">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-white/15 text-2xl mb-3">
                🌶️
            </div>
            <h1 class="text-xl font-extrabold tracking-tight">Panel Admin Basreng</h1>
            <p class="text-xs text-orange-100 mt-1">Silakan masuk untuk mengelola pesanan & jadwal PO</p>
        </div>

        <!-- Form Body -->
        <div class="p-6 sm:p-8 space-y-5">
            @if(session('ok'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
                ✅ {{ session('ok') }}
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold">
                ⚠️ {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-stone-700 mb-1.5">Email Admin</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@basreng.com"
                        required
                        autofocus
                        class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-red-700 focus:ring-2 focus:ring-red-700/20">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-stone-700 mb-1.5">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-red-700 focus:ring-2 focus:ring-red-700/20">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-stone-600 font-medium">
                        <input type="checkbox" name="remember" class="rounded accent-red-800 w-4 h-4">
                        Ingat sesi saya
                    </label>
                    <a href="{{ route('landing') }}" class="text-red-800 font-semibold hover:underline">
                        ← Ke Beranda
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-red-800 to-orange-700 hover:from-red-900 hover:to-orange-800 text-white font-bold text-sm py-3 rounded-xl shadow-md transition cursor-pointer">
                    Masuk ke Dashboard Admin
                </button>
            </form>
        </div>
    </div>

</body>

</html>