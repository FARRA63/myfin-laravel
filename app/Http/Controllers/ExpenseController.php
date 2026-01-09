<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // // tampil data
    // public function index()
    // {
    //     $expenses = Expense::with('category')
    //         ->where('user_id', Auth::id())
    //         ->latest()
    //         ->get();

    //     return view('expenses.index', compact('expenses'));
    // }

    public function index(Request $request)
    {
    $month = $request->month ?? now()->month;
    $year  = $request->year  ?? now()->year;

    $expenses = Expense::with('category')
        ->where('user_id', Auth::id())
        ->whereMonth('date', $month)
        ->whereYear('date', $year)
        ->latest()
        ->get();

    return view('expenses.index', compact(
        'expenses',
        'month',
        'year'
    ));
    }


    // form tambah
    // public function create()
    // {
    //     $categories = Category::all();
    //     return view('expenses.create', compact('categories'));
    // }
    public function create(Request $request)
    {
    $categories = Category::all();

    $month = $request->month ?? now()->month;
    $year  = $request->year  ?? now()->year;

    return view('expenses.create', compact(
        'categories',
        'month',
        'year'
    ));
    }

    // simpan data
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        Expense::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
        ]);

        return redirect()->route('expenses.index');
    }

    // form edit
    public function edit(Expense $expense)
    {
        $categories = Category::all();
        return view('expenses.edit', compact('expense','categories'));
    }

    // update data
    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'category_id' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $expense->update([
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
        ]);

        return redirect()->route('expenses.index');
    }

    // hapus data
    public function destroy(Expense $expense)
    {
        $expense->delete();
        return back();
    }
}
