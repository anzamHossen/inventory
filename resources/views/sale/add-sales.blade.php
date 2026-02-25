<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Sales') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif
                    {{-- Error Message --}}
                    @if (session('error'))
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif
                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('sales_store') }}">
                        @csrf
                        {{-- Customer Name --}}
                        <div class="mb-4">
                            <label class="block">Customer Name</label>
                            <input type="text" name="customer_name" class="border p-2 w-full" required>
                        </div>

                        {{-- Product Dropdown --}}
                        <div class="mb-4">
                            <label class="block">Product</label>
                            <select name="product_id" class="border p-2 w-full" required>
                                <option value="">--Select Product--</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} (Stock: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Quantity --}}
                        <div class="mb-4">
                            <label class="block">Quantity</label>
                            <input type="number" name="qty" class="border p-2 w-full" min="1" required>
                        </div>

                        {{-- Discount --}}
                        <div class="mb-4">
                            <label class="block">Discount (TK)</label>
                            <input type="number" name="discount" class="border p-2 w-full" value="0">
                        </div>

                        {{-- Paid Amount --}}
                        <div class="mb-4">
                            <label class="block">Paid Amount (TK)</label>
                            <input type="number" name="paid" class="border p-2 w-full" value="0" required>
                        </div>

                        {{-- Submit Button --}}
                        <button class="bg-blue-500 text-white px-4 py-2 rounded">
                            Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
