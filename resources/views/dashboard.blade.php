<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Personal Finance Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- 1. BÖLÜM: GERÇEK BAKİYE, TOPLAM GELİR VE GİDER KARTLARI -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-indigo-600">
                    <div class="text-sm font-medium text-gray-500 uppercase">Real Balance</div>
                    <div class="mt-2 text-3xl font-bold {{ $realBalance >= 0 ? 'text-indigo-600' : 'text-red-600' }}">
                        {{ number_format($realBalance, 2) }} €
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                    <div class="text-sm font-medium text-gray-500 uppercase">Total Income</div>
                    <div class="mt-2 text-3xl font-bold text-green-600">
                        +{{ number_format($totalIncome, 2) }} €
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-red-500">
                    <div class="text-sm font-medium text-gray-500 uppercase">Total Expenses</div>
                    <div class="mt-2 text-3xl font-bold text-red-600">
                        -{{ number_format($totalExpense, 2) }} €
                    </div>
                </div>
            </div>

            <!-- 2. BÖLÜM: YENİ GELİR / GİDER EKLEME FORMU -->
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add Income / Expense</h3>

                @if($categories->isEmpty())
                    <div class="text-sm text-amber-700 bg-amber-50 p-3 rounded border border-amber-300">
                        You need to create at least one category first. 
                        <a href="{{ route('categories.index') }}" class="underline font-semibold">Go to Categories</a>
                    </div>
                @else
                    <form action="{{ route('transactions.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                        @csrf
                        <input type="hidden" name="type" value="expense">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }} ({{ ucfirst($category->type) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Amount (€)</label>
                            <input type="number" step="0.01" min="0.01" name="amount" required placeholder="0.00" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date</label>
                            <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <input type="text" name="description" placeholder="Optional note..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>

                        <div>
                            <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                                Save Entry
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- 3. BÖLÜM: GEÇMİŞ İŞLEMLER LİSTESİ (DÜZENLEME VE SİLME) -->
            <div class="p-6 bg-white shadow sm:rounded-lg overflow-x-auto">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Transaction History</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Amount (€)</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-3 py-2 text-right font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $transaction)
                            <tr>
                                <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td class="px-3 py-2">
                                        <input type="date" name="transaction_date" value="{{ $transaction->transaction_date }}" required class="rounded border-gray-300 text-xs">
                                    </td>
                                    <td class="px-3 py-2">
                                        <select name="category_id" class="rounded border-gray-300 text-xs">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $transaction->category_id === $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-1 text-xs font-semibold rounded {{ $transaction->type === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($transaction->type) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="number" step="0.01" name="amount" value="{{ $transaction->amount }}" required class="w-24 rounded border-gray-300 text-xs">
                                    </td>
                                    <td class="px-3 py-2">
                                        <input type="text" name="description" value="{{ $transaction->description }}" class="w-full rounded border-gray-300 text-xs">
                                    </td>
                                    <td class="px-3 py-2 text-right space-x-1 whitespace-nowrap">
                                        <button type="submit" class="bg-blue-600 text-white px-2.5 py-1 rounded text-xs hover:bg-blue-700">Update</button>
                                </form>
                                        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline" onsubmit="return confirm('Delete this transaction?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-2.5 py-1 rounded text-xs hover:bg-red-700">Delete</button>
                                        </form>
                                    </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-4 text-center text-gray-500">No transactions recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>