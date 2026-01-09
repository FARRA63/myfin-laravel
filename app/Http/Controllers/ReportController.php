<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class ReportController extends Controller
{
    /**
     * Export laporan keuangan
     */
    public function exportPdf(Request $request)
    {
        $month = $request->month;
        $year  = $request->year;

        // ===== INCOME =====
        $incomes = Income::where('user_id', Auth::id())
            ->when($month, fn ($q) => $q->whereMonth('date', $month))
            ->when($year, fn ($q) => $q->whereYear('date', $year))
            ->get();

        $totalIncome = $incomes->sum('amount');

        // ===== EXPENSE (NON TABUNGAN) =====
        $expenses = Expense::where('user_id', Auth::id())
            ->when($month, fn ($q) => $q->whereMonth('date', $month))
            ->when($year, fn ($q) => $q->whereYear('date', $year))
            ->whereHas('category', function ($q) {
                $q->where('name', '!=', 'Tabungan');
            })
            ->get();

        $totalExpense = $expenses->sum('amount');

        // ===== TABUNGAN =====
        $tabungan = Expense::where('user_id', Auth::id())
            ->when($month, fn ($q) => $q->whereMonth('date', $month))
            ->when($year, fn ($q) => $q->whereYear('date', $year))
            ->whereHas('category', function ($q) {
                $q->where('name', 'Tabungan');
            })
            ->get();

        $totalTabungan = $tabungan->sum('amount');

        // ===== BALANCE =====
        // Tabungan dianggap "pengeluaran khusus"
        $balance = $totalIncome - ($totalExpense + $totalTabungan);
        
        return PDF::loadView('reports.finance', compact(
            'incomes',
            'expenses',
            'tabungan',
            'totalIncome',
            'totalExpense',
            'totalTabungan',
            'balance',
            'month',
            'year'
        ))->download('laporan-keuangan-myfin.pdf');
        
    }
}
