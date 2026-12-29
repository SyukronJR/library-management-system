<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'total_books' => Book::count(),
            'available_stock' => (int) Book::sum('stock_available'),
            'active_members' => Member::where('status', 'ACTIVE')->count(),
            'active_loans' => Loan::where('status', 'BORROWED')->count(),
            'overdue_loans' => Loan::where('status', 'BORROWED')
                ->whereDate('due_date', '<', $today)
                ->count(),
        ];

        $recentLoans = Loan::with('member')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentLoans'));
    }
}