<x-app-layout>
    <x-slot name='title'>
        Kasir - Daftar Transaksi
    </x-slot>

    <x-slot name='header'>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Kasir') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex gap-8">
        <div class="w-2/3 bg-white p-6 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold">Daftar Produk</h2>

                <form action="{{ route('cashier.index') }}" method="GET">
                    <div class="flex">
                        <input type="text" name="search" placeholder="Cari Produk..." class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ request('search') }}">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md ml-2 hover:bg-blue-600">⌕</button>
                    </div>
                </form>
            </div>
            <div class="grid grid-cols-3 gap-4">
                @foreach ($products as $product)
                    <div class="bg-gray-100 p-4 rounded-md shadow-sm">
                        <h3 class="font-bold text-lg">{{ $product->name }}</h3>
                        <p class="text-gray-600">Harga: Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="text-gray-600">Stok: {{ $product->stock }}</p>
                        <form action="{{ route('cashier.addToCart', $product) }}" method="POST" class="mt-4">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Beli</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="w-1/3 bg-white p-6 rounded-md shadow-md">
            <h2 class="text-2xl font-semibold mb-4">Keranjang Belanja</h2>
            @if (empty($cart))
                <p class="text-gray-600">Keranjang Anda kosong.</p>
            @else
                <ul class="space-y-4">
                    @foreach ($cart as $id => $item)
                        <li class="flex justify-between items-center">
                            <span>{{ $item['name'] }}</span>
                            <div class="flex item-center gap-4">
                                <form action="{{ route('cashier.updateQuantity', $id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="action" value="decrement">
                                    <button type="submit" class="bg-gray-200 text-gray-700 px-2 rounded-full hover:bg-gray-300">-</button>
                                </form>

                                <span class="font-bold">{{ $item['quantity'] }}</span>

                                <form action="{{ route('cashier.updateQuantity', $id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <input type="hidden" name="action" value="increment">
                                    <button type="submit" class="bg-gray-200 text-gray-700 px-2 rounded-full hover:bg-gray-300">+</button>
                                </form>

                                <span class="ml-4 font-semibold">Rp {{ number_format($item['price'] * $item['quantity']) }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4">
                    <strong>Total: Rp{{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <form action="{{ route('cashier.checkout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Checkout</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
