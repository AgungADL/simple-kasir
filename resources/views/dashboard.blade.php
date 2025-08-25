<x-app-layout>
    <x-slot name="title">
        Dashboard
    </x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (Auth::user()->role == 'admin')
                        <p class="text-lg font-semibold">Welcome, Admin!</p>
                        <p class="mt-2">You have full access to the system.</p>
                        <ul>
                            <li><a href="{{ route('admin.products.index') }}" class="text-blue-700 hover:text-blue-900 hover:underline">Kelola Produk</a></li>
                            <li><a href="{{ route('cashier.index') }}" class="text-blue-700 hover:text-blue-900 hover:underline">Kasir Panel</a></li>
                        </ul> 
                    @else
                        <p class="text-lg font-semibold">Welcome, User!</p>
                        <p class="mt-2">You have limited access to the system.</p>
                        <a href="{{ route('cashier.index') }}" class="text-blue-700 hover:text-blue-900 hover:underline">Kasir Panel</a>                       
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
