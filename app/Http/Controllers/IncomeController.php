<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    // Menampilkan list income
    // public function index()
    // {
    //     // Ambil income milik user login
    //     $incomes = Income::with('category')
    //     ->where('user_id', Auth::id())
    //     ->latest()
    //     ->get();


    //     return view('incomes.index', compact('incomes'));
    // }

    public function index(Request $request)
    {
    // 1. Ambil bulan & tahun dari request
    //    Kalau kosong → pakai bulan & tahun sekarang
    $month = $request->month ?? now()->month;
    $year  = $request->year  ?? now()->year;

    // 2. Ambil data income sesuai user + bulan + tahun
    $incomes = Income::with('category')
        ->where('user_id', Auth::id())
        ->whereMonth('date', $month)
        ->whereYear('date', $year)
        ->latest()
        ->get();

    // 3. Kirim data + filter ke view
    return view('incomes.index', compact(
        'incomes',
        'month',
        'year'
    ));
    }


    // Menampilkan form tambah income
    // public function create()
    // {
    //     $categories = Category::all();
    //     return view('incomes.create', compact('categories'));
    // }
    public function create(Request $request)
    {
    $categories = Category::all();

    $month = $request->month ?? now()->month;
    $year  = $request->year  ?? now()->year;

    return view('incomes.create', compact(
        'categories',
        'month',
        'year'
    ));
    }

    // Menyimpan data income baru
    public function store(Request $request)
    {
        $request->validate([
        'category_id' => 'required',
        'amount' => 'required|numeric',
        'date' => 'required|date',
    ]);

    Income::create([
        'user_id' => Auth::id(),
        'category_id' => $request->category_id,
        'amount' => $request->amount,
        'description' => $request->description,
        'date' => $request->date,
    ]);

        return redirect()->route('incomes.index')
            ->with('success', 'Income berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit(Income $income)
    {
        $categories = Category::all();
        return view('incomes.edit', compact('income','categories'));
    }


    // Update data income
    public function update(Request $request, Income $income)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'description' => 'required'
        ]);

       $income->update([
        'category_id' => $request->category_id,
        'amount' => $request->amount,
        'description' => $request->description,
        'date' => $request->date,
        ]);

        return redirect()->route('incomes.index')
        ->with('success', 'Income berhasil diupdate');

    }

    // Hapus income
    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()->route('incomes.index')
            ->with('success', 'Income berhasil dihapus');
    }
}
