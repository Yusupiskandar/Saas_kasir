<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\User;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SuperadminDashboardController extends Controller
{
    /**
     * Display the superadmin dashboard.
     */
    public function index(Request $request)
    {
        $selectedShopId = $request->input('shop_id');
        $shops = Shop::orderBy('name')->get();

        // Global or Filtered Stats
        $totalShops = Shop::when($selectedShopId, fn($q) => $q->where('id', $selectedShopId))->count();
        $totalUsers = User::when($selectedShopId, fn($q) => $q->where('shop_id', $selectedShopId))->count();
        $totalTransactions = Transaction::when($selectedShopId, fn($q) => $q->where('shop_id', $selectedShopId))->count();
        $totalSales = Transaction::when($selectedShopId, fn($q) => $q->where('shop_id', $selectedShopId))->sum('total');

        // Recent 5 shops registered (Always global platform-wide metric)
        $recentShops = Shop::latest()->limit(5)->get();

        // Recent 5 transactions (Filtered if shop is selected)
        $recentTransactions = Transaction::with(['user', 'shop'])
            ->when($selectedShopId, fn($q) => $q->where('shop_id', $selectedShopId))
            ->latest()
            ->limit(5)
            ->get();

        // Weekly sales data (Last 7 days, filtered by shop if selected)
        $weeklyDays = [];
        $weeklySalesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklyDays[] = $date->isoFormat('dddd');
            
            $sum = Transaction::whereDate('created_at', $date->format('Y-m-d'))
                ->when($selectedShopId, fn($q) => $q->where('shop_id', $selectedShopId))
                ->sum('total');
            $weeklySalesData[] = (int) $sum;
        }

        return view('superadmin.dashboard', compact(
            'totalShops',
            'totalUsers',
            'totalTransactions',
            'totalSales',
            'recentShops',
            'recentTransactions',
            'weeklyDays',
            'weeklySalesData',
            'shops',
            'selectedShopId'
        ));
    }

    /**
     * Display a list of registered shops.
     */
    public function shops(Request $request)
    {
        $query = Shop::withCount(['users', 'transactions'])->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        $shops = $query->paginate(10)->withQueryString();

        return view('superadmin.shops', compact('shops'));
    }

    /**
     * Display a list of all users across the platform.
     */
    public function users(Request $request)
    {
        $query = User::with('shop')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $query->paginate(10)->withQueryString();

        return view('superadmin.users', compact('users'));
    }

    /**
     * Delete a shop and all its cascaded records.
     */
    public function deleteShop($id)
    {
        $shop = Shop::findOrFail($id);
        
        // Prevent deleting a shop if there is only 1 shop remaining or similar restrictions if needed.
        // For SaaS Kasir, we allow deletion. Cascade constraints will wipe database records automatically.
        $shop->delete();

        return redirect()->route('superadmin.shops')->with('success', "Toko '{$shop->name}' dan semua datanya berhasil dihapus dari sistem.");
    }

    /**
     * Approve a registered shop.
     */
    public function approveShop($id)
    {
        $shop = Shop::findOrFail($id);
        $shop->update(['status' => 'approved']);

        return redirect()->route('superadmin.shops')->with('success', "Pendaftaran Toko '{$shop->name}' telah disetujui.");
    }

    /**
     * Reject a registered shop.
     */
    public function rejectShop($id)
    {
        $shop = Shop::findOrFail($id);
        $shop->update(['status' => 'rejected']);

        return redirect()->route('superadmin.shops')->with('success', "Pendaftaran Toko '{$shop->name}' telah ditolak.");
    }
}
