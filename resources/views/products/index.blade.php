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

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-sm mt-10 mb-10">
        <h1 class="text-xl font-bold mb-5 text-gray-800 flex items-center gap-2">
            <span class="material-icons text-blue-600">shopping_cart</span>
            Catat Transaksi Baru (Multiple Items)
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

        <form action="{{ route('transactions.store') }}" method="POST" id="form-transaksi">
            @csrf

            <h2 class="font-semibold text-gray-800 mb-2">Daftar Barang Belanja</h2>

            {{-- Judul kolom --}}
            <div class="hidden sm:grid grid-cols-12 gap-2 text-xs font-semibold text-gray-500 mb-1 px-1">
                <div class="col-span-5">Barang</div>
                <div class="col-span-2">Harga</div>
                <div class="col-span-2">Qty</div>
                <div class="col-span-2 text-right">Subtotal</div>
                <div class="col-span-1"></div>
            </div>

            {{-- Baris barang dibuat oleh JavaScript --}}
            <div id="cart-rows" class="space-y-2"></div>

            <button type="button" onclick="tambahBaris()"
                    class="mt-3 bg-blue-600 text-white text-sm px-4 py-2 rounded hover:bg-blue-700">
                + Tambah Barang
            </button>

            {{-- Total --}}
            <div class="flex justify-between items-center border-t mt-5 pt-4">
                <span class="font-semibold text-gray-800">Total</span>
                <span id="total-harga" class="text-xl font-bold text-gray-800">Rp 0</span>
            </div>

            <button type="submit"
                    class="mt-4 w-full bg-orange-600 text-white font-medium py-2 rounded hover:bg-orange-700">
                Simpan Transaksi
            </button>
        </form>
    </div>

    <script>
        // Data barang dari server (hanya yang stoknya > 0)
        const products = @json($products);
        // Isi keranjang sebelumnya kalau validasi gagal
        const oldItems = @json(old('items', []));

        const rowsEl  = document.getElementById('cart-rows');
        const totalEl = document.getElementById('total-harga');

        const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const cariProduk = (id) => products.find(p => String(p.id) === String(id));

        let counter = 0;

        function tambahBaris(productId = '', qty = 1) {
            const i = counter++;

            const options = products.map(p =>
                `<option value="${p.id}" ${String(p.id) === String(productId) ? 'selected' : ''}>
                    ${p.nama_barang} (stok: ${p.stok})
                </option>`
            ).join('');

            const row = document.createElement('div');
            row.className = 'grid grid-cols-12 gap-2 items-center';
            row.innerHTML = `
                <div class="col-span-12 sm:col-span-5">
                    <select name="items[${i}][product_id]" required
                            class="pilih-barang w-full border p-2 rounded bg-amber-100 focus:bg-white">
                        <option value="">-- Pilih Barang --</option>
                        ${options}
                    </select>
                </div>
                <div class="col-span-4 sm:col-span-2 harga text-sm text-gray-700">Rp 0</div>
                <div class="col-span-3 sm:col-span-2">
                    <input type="number" name="items[${i}][qty]" min="1" value="${qty}" required
                           class="qty w-full border p-2 rounded">
                </div>
                <div class="col-span-4 sm:col-span-2 subtotal text-sm text-right font-medium text-gray-800">Rp 0</div>
                <div class="col-span-1 text-center">
                    <button type="button" class="hapus text-red-500 hover:text-red-700" title="Hapus baris">
                        <span class="material-icons">close</span>
                    </button>
                </div>
            `;
            rowsEl.appendChild(row);

            row.querySelector('.pilih-barang').addEventListener('change', hitung);
            row.querySelector('.qty').addEventListener('input', hitung);
            row.querySelector('.hapus').addEventListener('click', () => {
                row.remove();
                hitung();
            });

            hitung();
        }

        function hitung() {
            let total = 0;

            rowsEl.querySelectorAll(':scope > div').forEach(row => {
                const produk = cariProduk(row.querySelector('.pilih-barang').value);
                const qtyInput = row.querySelector('.qty');
                const qty = parseInt(qtyInput.value) || 0;

                if (produk) {
                    qtyInput.max = produk.stok; // tidak boleh lebih dari stok
                    const subtotal = produk.harga * qty;
                    row.querySelector('.harga').textContent = rupiah(produk.harga);
                    row.querySelector('.subtotal').textContent = rupiah(subtotal);
                    total += subtotal;
                } else {
                    qtyInput.removeAttribute('max');
                    row.querySelector('.harga').textContent = 'Rp 0';
                    row.querySelector('.subtotal').textContent = 'Rp 0';
                }
            });

            totalEl.textContent = rupiah(total);
        }

        // Pastikan keranjang tidak kosong saat disimpan
        document.getElementById('form-transaksi').addEventListener('submit', (e) => {
            if (rowsEl.children.length === 0) {
                e.preventDefault();
                alert('Keranjang masih kosong. Tambahkan minimal satu barang.');
            }
        });

        // Tampilkan baris awal
        if (oldItems && Object.keys(oldItems).length) {
            Object.values(oldItems).forEach(it => tambahBaris(it.product_id ?? '', it.qty ?? 1));
        } else {
            tambahBaris();
        }
    </script>
</body>
</html>