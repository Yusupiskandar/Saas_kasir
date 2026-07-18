<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        if (auth()->user()->role === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }

        $today = Carbon::today()->format('Y-m-d');

        // Total sales today
        $todaySales = Transaction::whereDate('created_at', $today)->sum('total');

        // Total transactions count today
        $todayTransactionsCount = Transaction::whereDate('created_at', $today)->count();

        // Total products count
        $totalProducts = Product::count();

        // Low stock count (items with stock <= 5)
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        // Recent 5 transactions
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->limit(5)
            ->get();

        // Weekly sales data (Last 7 days)
        $weeklyDays = [];
        $weeklySalesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklyDays[] = $date->isoFormat('dddd'); // e.g. "Monday", "Tuesday", etc.
            
            $sum = Transaction::whereDate('created_at', $date->format('Y-m-d'))->sum('total');
            $weeklySalesData[] = (int) $sum;
        }

        return view('dashboard', compact(
            'todaySales',
            'todayTransactionsCount',
            'totalProducts',
            'lowStockCount',
            'recentTransactions',
            'weeklyDays',
            'weeklySalesData'
        ));
    }
}
