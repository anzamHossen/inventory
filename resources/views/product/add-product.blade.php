<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('store_product') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block">Product Name</label>
                            <input type="text" name="name" class="border p-2 w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block">Purchase Price</label>
                            <input type="number" name="purchase_price" class="border p-2 w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block">Sell Price</label>
                            <input type="number" name="sell_price" class="border p-2 w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block">Opening Stock</label>
                            <input type="number" name="stock" class="border p-2 w-full">
                        </div>

                        <button class="bg-blue-500 text-white px-4 py-2 rounded">
                            Save
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
