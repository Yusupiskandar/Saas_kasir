<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PosController extends Controller
{
    /**
     * Display the POS screen.
     */
    public function index()
    {
        $categories = Category::all();
        
        // Fetch all products with their categories, scoped automatically by TenantScope
        $products = Product::with('category')->latest()->get();

        return view('pos.index', compact('categories', 'products'));
    }

    /**
     * Handle cart checkout.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|integer|min:0',
            'tax' => 'nullable|integer|min:0',
            'payment_amount' => 'required|integer|min:0',
            'customer_name' => 'nullable|string|max:255',
        ]);

        $cartItems = $request->input('cart');
        $discount = $request->input('discount', 0) ?? 0;
        $tax = $request->input('tax', 0) ?? 0;
        $paymentAmount = $request->input('payment_amount');
        $customerName = $request->input('customer_name');
        
        $shopId = Auth::user()->shop_id;
        $userId = Auth::id();

        try {
            return DB::transaction(function () use ($cartItems, $discount, $tax, $paymentAmount, $customerName, $shopId, $userId) {
                $subtotal = 0;
                $totalCost = 0;
                $processedItems = [];

                // 1. Process items and lock for update to prevent race conditions
                foreach ($cartItems as $item) {
                    // Lock product row
                    $product = Product::lockForUpdate()->find($item['id']);

                    if (!$product) {
                        return response()->json([
                            'success' => false,
                            'message' => "Produk ID {$item['id']} tidak ditemukan."
                        ], 404);
                    }

                    // Check stock
                    if ($product->stock < $item['quantity']) {
                        return response()->json([
                            'success' => false,
                            'message' => "Stok produk '{$product->name}' tidak mencukupi. Sisa stok: {$product->stock}."
                        ], 422);
                    }

                    // Calculate totals
                    $itemSubtotal = $product->price * $item['quantity'];
                    $subtotal += $itemSubtotal;
                    
                    // Accumulate cost price (modal)
                    $totalCost += ($product->cost_price * $item['quantity']);

                    // Deduct stock
                    $product->decrement('stock', $item['quantity']);

                    $processedItems[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'cost_price' => $product->cost_price,
                        'quantity' => $item['quantity'],
                        'subtotal' => $itemSubtotal,
                    ];
                }

                $total = $subtotal - $discount + $tax;

                // Validate payment amount
                if ($paymentAmount < $total) {
                    return response()->json([
                        'success' => false,
                        'message' => "Pembayaran tidak mencukupi. Total yang harus dibayar: Rp " . number_format($total, 0, ',', '.')
                    ], 422);
                }

                $changeAmount = $paymentAmount - $total;

                // 2. Generate Invoice Number (e.g. INV-20260605-XXXX)
                $datePrefix = now()->format('Ymd');
                $randomStr = strtoupper(Str::random(4));
                $invoiceNumber = "INV-{$datePrefix}-{$randomStr}";

                // Calculate Net Profit: (Subtotal - Discount) - Cost Price (Tax is excluded since it is paid to the government)
                $profit = ($subtotal - $discount) - $totalCost;

                // 3. Create Transaction
                $ppnRate = Auth::user()->shop->ppn ?? 11;
                $transaction = Transaction::create([
                    'shop_id' => $shopId,
                    'user_id' => $userId,
                    'invoice_number' => $invoiceNumber,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $total,
                    'payment_amount' => $paymentAmount,
                    'change_amount' => $changeAmount,
                    'customer_name' => $customerName,
                    'ppn_rate' => $ppnRate,
                    'profit' => $profit,
                ]);

                // 4. Create Transaction Items
                foreach ($processedItems as $pItem) {
                    $pItem['transaction_id'] = $transaction->id;
                    TransactionItem::create($pItem);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil diproses.',
                    'transaction_id' => $transaction->id,
                    'invoice_number' => $transaction->invoice_number,
                    'total' => $transaction->total,
                    'payment_amount' => $transaction->payment_amount,
                    'change_amount' => $transaction->change_amount,
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
}
