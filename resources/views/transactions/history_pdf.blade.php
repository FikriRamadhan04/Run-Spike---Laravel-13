<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Transaksi RunSpike</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #2f0381;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid coral;
            padding-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            border: 1px solid #ddd;
            padding: 8px;
        }

        td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-row td {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">LAPORAN RIWAYAT TRANSAKSI RUNSPIKE</div>
        <p>Dicetak pada {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $key => $t)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $t->no_nota }}</td>
                    <td>{{ $t->created_at->format('d M Y H:i') }}</td>
                    <td>
                        @foreach ($t->details as $d)
                            {{ $d->product->nama_barang ?? '-' }}
                            x {{ $d->qty }}
                            (@ Rp {{ number_format($d->harga_satuan, 0, ',', '.') }})
                            <br>
                        @endforeach
                    </td>
                    <td class="text-right">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada transaksi.</td>
                </tr>
            @endforelse

            @if ($transactions->isNotEmpty())
                <tr class="total-row">
                    <td colspan="4" class="text-right">Total Keseluruhan</td>
                    <td class="text-right">Rp {{ number_format($transactions->sum('total_harga'), 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

</body>
</html>