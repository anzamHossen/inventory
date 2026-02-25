<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Sales Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET">
                        <div class="mb-4">
                            <label class="block">From </label>
                            <input type="date" name="from" class="border p-2 w-full" value="{{ $from ?? '' }}">
                        </div>      
                        <div class="mb-4">
                            <label class="block">To </label>
                            <input type="date" name="to" class="border p-2 w-full" value="{{ $to ?? '' }}">
                        </div>      

                         <button class="bg-blue-500 text-white px-4 py-2 rounded">
                            Filter
                        </button>
                    </form>

                    <h3 class="mt-3">Total Sell: {{ $totalSell ?? 0 }}</h3>
                    <h3>Total Expense: {{ $totalExpense ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
