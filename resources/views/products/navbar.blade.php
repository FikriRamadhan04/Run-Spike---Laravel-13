<nav class="bg-white shadow-sm mb-6">
    <div class="w-full px-6 py-3 flex items-center justify-between">

        {{-- Kiri: logo + menu --}}
        <div class="flex items-center gap-8">
            <span class="font-bold text-lg text-blue-600 tracking-wide">RunSpike</span>

            <div class="flex gap-5 text-sm font-medium">
                {{-- Menu Item --}}
                <a href="{{ route('products.index') }}"
                   class="flex items-center gap-1 transition {{ request()->routeIs('products.*')
                        ? 'text-blue-500 border-b-2 border-blue-500'
                        : 'text-gray-500 hover:text-blue-700' }}">
                    <span class="material-icons text-base">inventory_2</span>
                    Item
                </a>

                {{-- Menu Transaksi --}}
                <a href="{{ route('transactions.index') }}"
                   class="flex items-center gap-1 transition {{ request()->routeIs('transactions.index', 'transactions.store')
                        ? 'text-blue-500 border-b-2 border-blue-500'
                        : 'text-gray-500 hover:text-blue-500' }}">
                    <span class="material-icons text-base">receipt_long</span>
                    Transaksi
                </a>

                {{-- Menu Riwayat --}}
                <a href="{{ route('transactions.history') }}"
                   class="flex items-center gap-1 transition {{ request()->routeIs('transactions.history')
                        ? 'text-blue-500 border-b-2 border-blue-500'
                        : 'text-gray-500 hover:text-blue-500' }}">
                    <span class="material-icons text-base">history</span>
                    Riwayat
                </a>
            </div>
        </div>

        {{-- Kanan: logout --}}
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit"
                    class="flex items-center gap-1 text-sm font-medium text-gray-500 hover:text-red-500 transition">
                <span class="material-icons text-base">logout</span>
                Keluar
            </button>
        </form>

    </div>
</nav>