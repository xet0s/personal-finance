<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function __construct(private FinanceService $financeService)
    {
    }

    public function index()
    {
        $userId = Auth::id();

        $totalIncome = $this->financeService->getTotalIncome($userId);
        $totalExpense = $this->financeService->getTotalExpense($userId);
        $realBalance = $this->financeService->getRealBalance($userId);

        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $transactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'realBalance',
            'categories',
            'transactions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'amount'           => 'required|numeric|min:0.01',
            'type'             => 'required|in:income,expense',
            'description'      => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        $category = Category::where('user_id', Auth::id())->findOrFail($validated['category_id']);
        $validated['user_id'] = Auth::id();
        $validated['type'] = $category->type;

        Transaction::create($validated);

        return redirect()->route('dashboard')->with('success', 'Transaction added successfully.');
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'amount'           => 'required|numeric|min:0.01',
            'description'      => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        $category = Category::where('user_id', Auth::id())->findOrFail($validated['category_id']);
        $validated['type'] = $category->type;

        $transaction->update($validated);

        return redirect()->route('dashboard')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->delete();

        return redirect()->route('dashboard')->with('success', 'Transaction deleted successfully.');
    }
}