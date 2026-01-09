<?php

// Namespace controller dashboard
namespace App\Http\Controllers;

// Import model Income (tabel pemasukan)
use App\Models\Income;

// Import model Expense (tabel pengeluaran)
use App\Models\Expense;

// Import Request untuk mengambil input filter (bulan & tahun)
use Illuminate\Http\Request;

// Import Auth untuk mengambil user yang sedang login
use Illuminate\Support\Facades\Auth;

// Import DB untuk query agregat (SUM, JOIN, GROUP BY)
use Illuminate\Support\Facades\DB;

// Controller untuk halaman Dashboard
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard
     * - Filter otomatis bulan & tahun
     * - Perhitungan keuangan
     * - Smart notification
     * - Data grafik & insight
     */
    public function index(Request $request)
    {
        /**
         * =========================
         * FILTER BULAN & TAHUN
         * =========================
         * Jika user memilih filter → pakai input
         * Jika tidak → pakai bulan & tahun sekarang
         */
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;

        /**
         * =========================
         * TOTAL INCOME (TERFILTER)
         * =========================
         * - Hanya data milik user login
         * - Difilter berdasarkan bulan & tahun
         * - Dijumlahkan (SUM amount)
         */
        $incomeThisMonth = Income::where('user_id', Auth::id())
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');

        /**
         * =========================
         * TOTAL EXPENSE (TERFILTER)
         * =========================
         */
        $expenseThisMonth = Expense::where('user_id', Auth::id())
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');

        /**
         * =========================
         * HITUNG SALDO
         * =========================
         * Saldo = Total Income - Total Expense
         */
        $balance = $incomeThisMonth - $expenseThisMonth;

        /**
         * =========================
         * SMART NOTIFICATION
         * =========================
         * Sistem memberikan notifikasi otomatis
         * berdasarkan kondisi keuangan user
         */
        if ($expenseThisMonth > $incomeThisMonth) {
            // Jika pengeluaran lebih besar dari pemasukan
            $alertType = 'danger';
            $alertMessage = '🚨 Pengeluaran kamu lebih besar dari pemasukan. Kurangi pengeluaran!';
        } elseif ($balance < 100000) {
            // Jika saldo hampir habis
            $alertType = 'warning';
            $alertMessage = '⚠️ Saldo kamu hampir habis. Atur keuangan dengan baik.';
        } elseif ($balance >= 1000000) {
            // Jika saldo sangat sehat
            $alertType = 'success';
            $alertMessage = '🎉 Keuangan kamu sangat sehat. Pertahankan!';
        } else {
            // Kondisi normal
            $alertType = 'info';
            $alertMessage = 'ℹ️ Keuangan kamu stabil.';
        }

        /**
         * =========================
         * EXPENSE PER KATEGORI
         * =========================
         * - Join tabel expenses & categories
         * - Hitung total pengeluaran per kategori
         * - Digunakan untuk pie chart
         */
        $expenseByCategory = Expense::where('expenses.user_id', Auth::id())
            ->whereMonth('expenses.date', $month)
            ->whereYear('expenses.date', $year)
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->select(
                'categories.name as category',
                DB::raw('SUM(expenses.amount) as total')
            )
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        /**
         * Jika tidak ada data pengeluaran
         * → isi dummy agar chart tidak error
         */
        if ($expenseByCategory->isEmpty()) {
            $expenseByCategory = collect([
                'Tidak ada pengeluaran' => 1
            ]);
        }

        /**
         * =========================
         * INSIGHT KATEGORI TERBESAR
         * =========================
         * Ambil kategori dengan pengeluaran tertinggi
         */
        $topCategory = $expenseByCategory->keys()->first();
        $topAmount   = $expenseByCategory->values()->first();

        /**
         * =========================
         * KIRIM DATA KE VIEW
         * =========================
         */
        return view('dashboard', compact(
            'incomeThisMonth',
            'expenseThisMonth',
            'balance',
            'alertType',
            'alertMessage',
            'expenseByCategory',
            'topCategory',
            'topAmount',
            'month',
            'year'
        ));
    }
}
