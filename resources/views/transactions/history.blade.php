<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="bg-gray-100">
    @include('products.navbar')

    <div class="max-w-4xl mx-auto bg-white p-6 rounded-sm mt-10 mb-10">
        <div class="flex items-center justify-between mb-5">
            <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-icons text-blue-600">history</span>
                Riwayat Transaksi
            </h1>

            @if ($transactions->isNotEmpty())
                <a href="{{ route('transactions.history.pdf') }}"
                   class="bg-red-500 text-white px-4 py-2 rounded-2xl font-medium flex items-center gap-1 hover:bg-red-700 transition">
                    <span class="material-icons text-sm">picture_as_pdf</span>
                    Simpan Sebagai PDF
                </a>
            @endif
        </div>

        @if ($transactions->isEmpty())
            <p class="text-center text-gray-500 py-8">Belum ada transaksi.</p>
        @else
            <table class="table-auto w-full">
                <thead>
                    <tr class="bg-gray-300">
                        <th class="border p-2 text-left">No. Nota</th>
                        <th class="border p-2 text-left">Tanggal</th>
                        <th class="border p-2 text-left">Barang</th>
                        <th class="border p-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $t)
                        <tr>
                            <td class="border p-2 align-top">{{ $t->no_nota }}</td>
                            <td class="border p-2 align-top">{{ $t->created_at->format('d M Y H:i') }}</td>
                            <td class="border p-2">
                                @foreach ($t->details as $d)
                                    <div>
                                        {{ $d->product->nama_barang ?? '-' }}
                                        &times; {{ $d->qty }}
                                        <span class="text-gray-500 text-sm">
                                            (@ Rp {{ number_format($d->harga_satuan, 0, ',', '.') }})
                                        </span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="border p-2 text-right align-top">
                                Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-100 font-bold">
                        <td colspan="3" class="border p-2 text-right">Total Keseluruhan</td>
                        <td class="border p-2 text-right">
                            Rp {{ number_format($transactions->sum('total_harga'), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        @endif
    </div>
</body>
</html>