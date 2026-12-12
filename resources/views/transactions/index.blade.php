<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="bg-gray-100">
    @include('products.navbar')

    <div class="max-w-xl mx-auto bg-white p-6 rounded-sm mt-10">
        <h1 class="text-xl font-bold mb-5 text-gray-800 flex items-center gap-2">
            <span class="material-icons text-blue-600">
                shopping_cart
            </span>
            Input Transaksi
        </h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 text-sm mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-2 text-sm mb-4 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <label for="product_id" class="text-gray-800 block mb-1">Pilih Barang</label>
            <select name="product_id" id="product_id" class="w-full border p-2 mb-4 rounded bg-amber-100 focus:bg-white">
                <option value="">-- Pilih Item --</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_barang }} (stok: {{ $p->stok }}) - Rp {{ number_format($p->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>

            <label for="qty" class="text-gray-800 block mb-1">Jumlah (Qty)</label>
            <input type="number" name="qty" id="qty" min="1" value="{{ old('qty', 1) }}" class="w-full border p-2 mb-4 rounded">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan Transaksi
            </button>
        </form>
    </div>
</body>
</html>