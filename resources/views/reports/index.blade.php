<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Financial Reports & Analysis") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- TARİH ARALIĞI SEÇİM FİLTRESİ -->
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Select Reporting Period</h3>
                <form action="{{ route('reports.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" required class="mt-1 block rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" required class="mt-1 block rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                        Generate Report
                    </button>
                </form>
            </div>

            <!-- BÖLÜM 1: İSTATİSTİKSEL ANALİZ (MIN, MAX, ORTALAMA) -->
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">1. Statistical Analysis (Min / Max / Average)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border rounded-lg p-4 bg-red-50/40">
                        <h4 class="font-semibold text-red-700 mb-3">Expense Statistics</h4>
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div class="bg-white p-3 rounded shadow-sm">
                                <span class="block text-xs text-gray-500 uppercase">Min Expense</span>
                                <span class="text-lg font-bold text-gray-800">{{ number_format($stats['min_expense'], 2) }} €</span>
                            </div>
                            <div class="bg-white p-3 rounded shadow-sm">
                                <span class="block text-xs text-gray-500 uppercase">Max Expense</span>
                                <span class="text-lg font-bold text-red-600">{{ number_format($stats['max_expense'], 2) }} €</span>
                            </div>
                            <div class="bg-white p-3 rounded shadow-sm">
                                <span class="block text-xs text-gray-500 uppercase">Avg Expense</span>
                                <span class="text-lg font-bold text-gray-800">{{ number_format($stats['avg_expense'], 2) }} €</span>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded-lg p-4 bg-green-50/40">
                        <h4 class="font-semibold text-green-700 mb-3">Income Statistics</h4>
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div class="bg-white p-3 rounded shadow-sm">
                                <span class="block text-xs text-gray-500 uppercase">Min Income</span>
                                <span class="text-lg font-bold text-gray-800">{{ number_format($stats['min_income'], 2) }} €</span>
                            </div>
                            <div class="bg-white p-3 rounded shadow-sm">
                                <span class="block text-xs text-gray-500 uppercase">Max Income</span>
                                <span class="text-lg font-bold text-green-600">{{ number_format($stats['max_income'], 2) }} €</span>
                            </div>
                            <div class="bg-white p-3 rounded shadow-sm">
                                <span class="block text-xs text-gray-500 uppercase">Avg Income</span>
                                <span class="text-lg font-bold text-gray-800">{{ number_format($stats['avg_income'], 2) }} €</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BÖLÜM 2: KATEGORİYE GÖRE TOPLAMLAR -->
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">2. Summated by Category ({{ $startDate }} to {{ $endDate }})</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Transaction Count</th>
                            <th class="px-4 py-2 text-right font-medium text-gray-500 uppercase">Total Amount (€)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($categorySummary as $summary)
                            <tr>
                                <td class="px-4 py-2 font-medium text-gray-900">{{ $summary->category->name ?? 'Unknown' }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 text-xs font-semibold rounded {{ $summary->type === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($summary->type) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-gray-600">{{ $summary->count }}</td>
                                <td class="px-4 py-2 text-right font-bold {{ $summary->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($summary->total_amount, 2) }} €
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">No category data for the selected period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- BÖLÜM 3: DÖNEM İŞLEMLERİ RAPORU -->
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">3. Period Transactions Report ({{ $startDate }} to {{ $endDate }})</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-4 py-2 text-right font-medium text-gray-500 uppercase">Amount (€)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $transaction)
                            <tr>
                                <td class="px-4 py-2 text-gray-600">{{ $transaction->transaction_date }}</td>
                                <td class="px-4 py-2 font-medium text-gray-900">{{ $transaction->category->name ?? 'Unknown' }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $transaction->description ?? '-' }}</td>
                                <td class="px-4 py-2 text-right font-semibold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }} €
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">No transactions found in this date range.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
