<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Collection;

/**
 * Service class encapsulating financial calculations and statistical reporting
 * for the Personal Finance Tracking Application.
 */
class FinanceService
{
    /**
     * Calculate the total income for a specific user.
     */
    public function getTotalIncome(int $userId): float
    {
        return (float) Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');
    }
    /**
     * Calculate the total expenses for a specific user.
     */
    public function getTotalExpense(int $userId): float
    {
        return (float) Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');
    }
    /**
     * Compute the real net balance (Total Income - Total Expenses).
     */
    public function getRealBalance(int $userId): float
    {
        return $this->getTotalIncome($userId) - $this->getTotalExpense($userId);
    }
    /**
     * Retrieve all user transactions within a selected date range.
     */     
    public function getPeriodReport(int $userId, string $startDate, string $endDate): Collection
    {
        return Transaction::with('category')
            ->where('user_id', $userId)
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderByDesc('transaction_date')
            ->get();
    }
    /**
     * Group transactions by category and compute totals and counts for a given period.
     */
    public function getCategorySummary(int $userId, string $startDate, string $endDate): Collection
    {
        return Transaction::with('category')
            ->where('user_id', $userId)
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->selectRaw('category_id, type, SUM(amount) as total_amount, COUNT(*) as count')
            ->groupBy('category_id', 'type')
            ->get();
    }
    /**
     * Compute minimum, maximum, and average statistics for both expenses and income.
     */
    public function getStats(int $userId, string $startDate, string $endDate): array
    {
        $query = Transaction::where('user_id', $userId)
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        return [
            'min_expense' => (float) ((clone $query)->where('type', 'expense')->min('amount') ?? 0),
            'max_expense' => (float) ((clone $query)->where('type', 'expense')->max('amount') ?? 0),
            'avg_expense' => (float) ((clone $query)->where('type', 'expense')->avg('amount') ?? 0),
            'min_income'  => (float) ((clone $query)->where('type', 'income')->min('amount') ?? 0),
            'max_income'  => (float) ((clone $query)->where('type', 'income')->max('amount') ?? 0),
            'avg_income'  => (float) ((clone $query)->where('type', 'income')->avg('amount') ?? 0),
        ];
    }
}