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
                   <table class="border w-full text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2">#</th>
                                <th class="border px-4 py-2">Customer</th>
                                <th class="border px-4 py-2">Product</th>
                                <th class="border px-4 py-2">Qty</th>
                                <th class="border px-4 py-2">Total</th>
                                <th class="border px-4 py-2">Discount</th>
                                <th class="border px-4 py-2">VAT</th>
                                <th class="border px-4 py-2">Final</th>
                                <th class="border px-4 py-2">Paid</th>
                                <th class="border px-4 py-2">Due</th>
                                <th class="border px-4 py-2">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                                <tr>
                                    <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="border px-4 py-2">{{ $sale->customer_name ?? '' }}</td>
                                    <td class="border px-4 py-2">{{ $sale->product->name ?? ''}}</td>
                                    <td class="border px-4 py-2">{{ $sale->qty ?? '' }}</td>
                                    <td class="border px-4 py-2">{{ $sale->total_amount ?? '' }}</td>
                                    <td class="border px-4 py-2">{{ $sale->discount ?? ''}}</td>
                                    <td class="border px-4 py-2">{{ $sale->vat ?? ''}}</td>
                                    <td class="border px-4 py-2">{{ $sale->final_amount ?? ''}}</td>
                                    <td class="border px-4 py-2">{{ $sale->paid ?? ''}}</td>
                                    <td class="border px-4 py-2">{{ $sale->due ?? ''}}</td>
                                    <td class="border px-4 py-2">{{ $sale->sale_date ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
