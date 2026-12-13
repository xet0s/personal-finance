<?php

namespace App\Http\Controllers;

use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct(private FinanceService $financeService)
    {
    }

    public function index(Request $request)
    {
        $userId = Auth::id();

        // Varsayılan olarak içinde bulunulan ayın başı ve sonu seçili gelir
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

        // 1. Bölüm: Tarih aralığındaki işlemler
        $transactions = $this->financeService->getPeriodReport($userId, $startDate, $endDate);

        // 2. Bölüm: Kategoriye göre toplamlar
        $categorySummary = $this->financeService->getCategorySummary($userId, $startDate, $endDate);

        // 3. Bölüm: İstatistiksel analiz (Min, Max, Ortalama)
        $stats = $this->financeService->getStats($userId, $startDate, $endDate);

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'transactions',
            'categorySummary',
            'stats'
        ));
    }
}