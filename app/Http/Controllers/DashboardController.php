<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\Transaction;
use App\Models\ExpirationAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show the dashboard
     */
    public function index()
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Get total products
        $totalProducts = Product::count();

        // Get total inventory value
        $totalStockValue = $this->getTotalStockValue();

        // Get low stock products
        $lowStockProducts = Product::with('inventories')->get()->filter(function ($product) {
            return $product->getCurrentStock() <= $product->min_stock;
        });

        $lowStockCount = $lowStockProducts->count();

        // Get products expiring soon (within 30 days)
        $expiringProducts = Inventory::with('product')
            ->expiringSoon(30)
            ->get();

        // Get recent transactions
        $recentTransactions = Transaction::with(['product', 'creator'])
            ->latest()
            ->limit(10)
            ->get();

        // Get pending transactions for managers
        $pendingTransactions = [];
        if ($user->canApproveTransactions()) {
            $pendingTransactions = Transaction::with(['product', 'creator'])
                ->pending()
                ->latest()
                ->limit(5)
                ->get();
        }

        // Stock summary by category
        $stockByCategory = Product::select('category', DB::raw('COUNT(*) as total_products'))
            ->groupBy('category')
            ->get();

        // Monthly transaction summary
        $monthlyInbound = Transaction::inbound()
            ->approved()
            ->whereMonth('transaction_date', Carbon::now()->month)
            ->whereYear('transaction_date', Carbon::now()->year)
            ->sum('quantity');

        $monthlyOutbound = Transaction::outbound()
            ->approved()
            ->whereMonth('transaction_date', Carbon::now()->month)
            ->whereYear('transaction_date', Carbon::now()->year)
            ->sum('quantity');

        return view('dashboard', compact(
            'totalProducts',
            'totalStockValue',
            'lowStockCount',
            'lowStockProducts',
            'expiringProducts',
            'recentTransactions',
            'pendingTransactions',
            'stockByCategory',
            'monthlyInbound',
            'monthlyOutbound'
        ));
    }

    /**
     * Calculate total stock value
     */
    private function getTotalStockValue()
    {
        $products = Product::with('inventories')->get();
        $totalValue = 0;

        foreach ($products as $product) {
            $stock = $product->getCurrentStock();
            $totalValue += $stock * $product->price_per_unit;
        }

        return $totalValue;
    }
}
