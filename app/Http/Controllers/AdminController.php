<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\FinancialTransaction;
use App\Models\Gallery;
use App\Models\Post;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCitizens = Citizen::count();
        $totalIncome = FinancialTransaction::income()->sum('amount');
        $totalExpense = FinancialTransaction::expense()->sum('amount');
        $saldo = $totalIncome - $totalExpense;
        $totalPosts = Post::count();
        $totalGalleries = Gallery::count();
        $recentTransactions = FinancialTransaction::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalCitizens', 'saldo', 'totalPosts', 'totalGalleries', 'recentTransactions'
        ));
    }

    public function about()
    {
        return view('admin.about');
    }
}
