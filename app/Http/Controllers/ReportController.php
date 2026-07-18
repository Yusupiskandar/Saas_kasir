<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display the transaction reports list.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('user')->latest();

        // Filter by invoice number or customer name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%');
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // Calculate summary stats for the filtered queries
        $statsQuery = clone $query;
        $totalSales = $statsQuery->sum('total');
        $totalDiscount = $statsQuery->sum('discount');
        $totalTax = $statsQuery->sum('tax');
        $totalProfit = $statsQuery->sum('profit');
        $totalTransactions = $statsQuery->count();

        // Paginate results
        $transactions = $query->paginate(10)->withQueryString();

        return view('reports.index', compact(
            'transactions',
            'totalSales',
            'totalDiscount',
            'totalTax',
            'totalProfit',
            'totalTransactions'
        ));
    }

    /**
     * Display transaction details for print.
     */
    public function print($id)
    {
        // TenantScope automatically scopes by current shop_id
        $transaction = Transaction::with(['user', 'items.product', 'shop'])->findOrFail($id);

        return view('reports.print', compact('transaction'));
    }

    /**
     * Get transaction details as JSON.
     */
    public function show($id)
    {
        $transaction = Transaction::with(['user', 'items.product'])->findOrFail($id);
        return response()->json([
            'success' => true,
            'transaction' => $transaction
        ]);
    }

    /**
     * Export transaction reports list as CSV.
     */
    public function export(Request $request)
    {
        $query = Transaction::with('user')->latest();

        // Filter by invoice number or customer name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%');
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        $transactions = $query->get();

        $totalSales = $transactions->sum('total');
        $totalProfit = $transactions->sum('profit');

        $fileName = 'laporan_transaksi_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No. Invoice', 'Pelanggan', 'Tanggal & Waktu', 'Subtotal', 'Diskon', 'PPN', 'Total Akhir', 'Keuntungan', 'Kasir'];

        $callback = function() use ($transactions, $columns, $totalSales, $totalProfit) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fputs($file, "\xEF\xBB\xBF");
            
            fputcsv($file, $columns, ';');

            foreach ($transactions as $tx) {
                fputcsv($file, [
                    $tx->invoice_number,
                    $tx->customer_name ?? '-',
                    $tx->created_at->format('d/m/Y H:i'),
                    $tx->subtotal,
                    $tx->discount,
                    $tx->tax,
                    $tx->total,
                    $tx->profit,
                    $tx->user->name ?? 'Kasir'
                ], ';');
            }

            // Separator row
            fputcsv($file, [], ';');

            // Total rows
            fputcsv($file, ['', '', '', '', '', '', 'Total Akhir', $totalSales, ''], ';');
            fputcsv($file, ['', '', '', '', '', '', 'Total Keuntungan', $totalProfit, ''], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
