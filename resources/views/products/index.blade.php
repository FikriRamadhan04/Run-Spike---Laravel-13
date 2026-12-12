<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tabel Item</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="p-4">
    @include('products.navbar')

    {{-- Pesan sukses & error validasi --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mt-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mt-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tombol aksi --}}
    <div class="flex items-center gap-2 mt-4">
        <button onclick="toggle_modal()" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">
            + Tambah Item
        </button>
        <a href="{{ route('products.pdf') }}"
           class="bg-red-500 text-white px-4 py-2 rounded-2xl font-medium flex items-center gap-1 hover:bg-red-700 transition">
            <span class="material-icons text-sm">picture_as_pdf</span>
            Simpan Sebagai PDF
        </a>
    </div>

    <table class="table-auto w-full mt-5">
        <thead>
            <tr class="bg-gray-300">
                <th class="border p-2">Nama Item</th>
                <th class="border p-2">Harga</th>
                <th class="border p-2">Stok</th>
                <th class="border p-2">Deskripsi</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $p)
                <tr>
                    <td class="border p-2">{{ $p->nama_barang }}</td>
                    <td class="border p-2">Rp. {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="border p-2">{{ $p->stok }}</td>
                    <td class="border p-2">{{ $p->deskripsi }}</td>
                    <td class="border p-2 text-center">
                        <div class="flex items-center justify-center gap-4">
                            <button type="button" onclick='toggle_edit(@json($p))' class="text-green-500 font-medium">
                                <span class="material-icons">edit</span>
                            </button>

                            <form action="{{ route('products.destroy', $p->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 font-medium">
                                    <span class="material-icons">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border p-4 text-center text-gray-500">Belum ada item.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Modal Tambah -->
    <div id="modal-tambah-item" class="fixed inset-0 z-50 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
            <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>
            <form action="{{ route('products.store') }}" method="post">
                @csrf
                <label for="nama_barang" class="text-sm">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>

                <label for="harga" class="text-sm">Harga</label>
                <input type="number" id="harga" name="harga" min="0" class="w-full border p-2 mb-3 rounded" required>

                <label for="stok" class="text-sm">Stok</label>
                <input type="number" id="stok" name="stok" min="0" class="w-full border p-2 mb-3 rounded" required>

                <label for="deskripsi" class="text-sm">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="w-full border p-2 mb-3 rounded"></textarea>

                <div class="flex justify-end gap-3 mt-2">
                    <button type="button" onclick="toggle_modal()" class="text-gray-500">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="modal-edit-item" class="fixed inset-0 z-50 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded-2xl shadow-lg w-96">
            <h2 class="text-lg font-bold mb-4">Edit Item</h2>
            <form id="form-edit" method="post">
                @csrf
                @method('PUT')
                <label for="edit_nama_barang" class="text-sm">Nama Barang</label>
                <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>

                <label for="edit_harga" class="text-sm">Harga</label>
                <input type="number" id="edit_harga" name="harga" min="0" class="w-full border p-2 mb-3 rounded" required>

                <label for="edit_stok" class="text-sm">Stok</label>
                <input type="number" id="edit_stok" name="stok" min="0" class="w-full border p-2 mb-3 rounded" required>

                <label for="edit_deskripsi" class="text-sm">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" class="w-full border p-2 mb-3 rounded"></textarea>

                <div class="flex justify-end gap-3 mt-2">
                    <button type="button" onclick="close_edit()" class="text-gray-500">Batal</button>
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-2xl">Kirim</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const baseProductUrl = "{{ url('/products') }}";

        function toggle_modal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function toggle_edit(item) {
            const modal = document.getElementById('modal-edit-item');
            document.getElementById('form-edit').action = `${baseProductUrl}/${item.id}`;
            document.getElementById('edit_nama_barang').value = item.nama_barang ?? '';
            document.getElementById('edit_harga').value = item.harga ?? '';
            document.getElementById('edit_stok').value = item.stok ?? '';
            document.getElementById('edit_deskripsi').value = item.deskripsi ?? '';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function close_edit() {
            const modal = document.getElementById('modal-edit-item');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>
</body>
</html>