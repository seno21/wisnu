<?php

namespace App\Http\Controllers;

use App\Models\FinancialTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = FinancialTransaction::with('user');

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('transaction_date', $request->month)
                  ->whereYear('transaction_date', $request->year);
        }

        $financialTransactions = $query->latest()->get();

        $totalIncome = $financialTransactions->where('type', 'income')->sum('amount');
        $totalExpense = $financialTransactions->where('type', 'expense')->sum('amount');
        $saldo = $totalIncome - $totalExpense;

        return view('admin.finance.index', compact('financialTransactions', 'totalIncome', 'totalExpense', 'saldo'));
    }

    public function create(): View
    {
        return view('admin.finance.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|max:100',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable',
            'transaction_date' => 'required|date',
        ]);

        $validated['user_id'] = $request->user()->id;

        $transaction = FinancialTransaction::create($validated);

        activity_log(
            $request->user(),
            'create',
            'FinancialTransaction',
            $transaction->id,
            "Membuat transaksi {$transaction->category}: Rp " . number_format($transaction->amount, 0, ',', '.'),
            null,
            $validated,
            $request
        );

        return redirect()->route('admin.finance.index')->with('success', 'Transaction created successfully.');
    }

    public function destroy(Request $request, FinancialTransaction $financialTransaction): RedirectResponse
    {
        $oldValues = $financialTransaction->only(['type', 'category', 'amount', 'description', 'transaction_date']);
        $description = "Menghapus transaksi {$financialTransaction->category}: Rp " . number_format($financialTransaction->amount, 0, ',', '.');

        $financialTransaction->delete();

        activity_log(
            $request->user(),
            'delete',
            'FinancialTransaction',
            $financialTransaction->id,
            $description,
            $oldValues,
            null,
            $request
        );

        return redirect()->route('admin.finance.index')->with('success', 'Transaction deleted successfully.');
    }

    public function report(Request $request): View
    {
        $query = FinancialTransaction::with('user');

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('transaction_date', $request->month)
                  ->whereYear('transaction_date', $request->year);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category', 'LIKE', '%' . $request->category . '%');
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('category', 'LIKE', '%' . $request->search . '%');
            });
        }

        $transactions = $query->latest()->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $saldo = $totalIncome - $totalExpense;

        return view('admin.finance.report', compact('transactions', 'totalIncome', 'totalExpense', 'saldo'));
    }

    public function exportPdf(Request $request)
    {
        $query = FinancialTransaction::with('user');

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('transaction_date', $request->month)
                  ->whereYear('transaction_date', $request->year);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category', 'LIKE', '%' . $request->category . '%');
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('category', 'LIKE', '%' . $request->search . '%');
            });
        }

        $transactions = $query->latest()->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $saldo = $totalIncome - $totalExpense;

        $pdf = Pdf::loadView('admin.finance.pdf', compact('transactions', 'totalIncome', 'totalExpense', 'saldo'));
        return $pdf->download('laporan-keuangan.pdf');
    }
}
