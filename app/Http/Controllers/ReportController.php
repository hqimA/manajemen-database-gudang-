<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Stock report - current stock levels
     */
    public function stock(Request $request)
    {
        $query = Product::with('inventories');

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Filter low stock only
        if ($request->has('low_stock_only') && $request->low_stock_only) {
            $query->lowStock();
        }

        $products = $query->get()->map(function ($product) {
            return [
                'product' => $product,
                'current_stock' => $product->getCurrentStock(),
                'available_stock' => $product->getAvailableStock(),
                'is_low_stock' => $product->isLowStock(),
            ];
        });

        $categories = Product::select('category')->distinct()->pluck('category');

        return view('reports.stock', compact('products', 'categories'));
    }

    /**
     * Valuation report - stock value
     */
    public function valuation(Request $request)
    {
        $query = Product::with('inventories');

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $products = $query->get()->map(function ($product) {
            $stock = $product->getCurrentStock();
            $value = $product->getStockValue();
            
            return [
                'product' => $product,
                'current_stock' => $stock,
                'unit_price' => $product->price_per_unit,
                'total_value' => $value,
            ];
        });

        $totalStockValue = $products->sum('total_value');
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('reports.valuation', compact('products', 'totalStockValue', 'categories'));
    }

    /**
     * Movement report - stock movements over time
     */
    public function movement(Request $request)
    {
        // Default to current month
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->toDateString();

        $products = Product::all();

        $reportData = $products->map(function ($product) use ($startDate, $endDate) {
            // Get stock at start of period (all inbound before start date minus all outbound before start date)
            $stockAtStart = $this->calculateStockAtDate($product->id, $startDate);

            // Get movements during period
            $inbound = Transaction::where('product_id', $product->id)
                ->inbound()
                ->approved()
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->sum('quantity');

            $outbound = Transaction::where('product_id', $product->id)
                ->outbound()
                ->approved()
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->sum('quantity');

            $adjustments = Transaction::where('product_id', $product->id)
                ->where('transaction_type', Transaction::TYPE_ADJUSTMENT)
                ->approved()
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->sum('quantity');

            $stockAtEnd = $stockAtStart + $inbound - $outbound + $adjustments;

            return [
                'product' => $product,
                'stock_awal' => $stockAtStart,
                'pemasukan' => $inbound,
                'pengeluaran' => $outbound,
                'penyesuaian' => $adjustments,
                'stock_akhir' => $stockAtEnd,
            ];
        });

        return view('reports.movement', compact('reportData', 'startDate', 'endDate'));
    }

    /**
     * Expiring products report
     */
    public function expiring(Request $request)
    {
        $days = $request->days ?? 30;

        $expiringInventories = Inventory::with('product')
            ->expiringSoon($days)
            ->get();

        return view('reports.expiring', compact('expiringInventories', 'days'));
    }

    /**
     * Transaction history report
     */
    public function transactions(Request $request)
    {
        $query = Transaction::with(['product', 'supplier', 'creator']);

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('transaction_type', $request->type);
        }

        // Filter by product
        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        $transactions = $query->latest('transaction_date')->paginate(50);
        $products = Product::orderBy('name')->get();

        return view('reports.transactions', compact('transactions', 'products'));
    }

    /**
     * Calculate stock at a specific date
     */
    private function calculateStockAtDate($productId, $date)
    {
        $inbound = Transaction::where('product_id', $productId)
            ->inbound()
            ->approved()
            ->where('transaction_date', '<', $date)
            ->sum('quantity');

        $outbound = Transaction::where('product_id', $productId)
            ->outbound()
            ->approved()
            ->where('transaction_date', '<', $date)
            ->sum('quantity');

        $adjustments = Transaction::where('product_id', $productId)
            ->where('transaction_type', Transaction::TYPE_ADJUSTMENT)
            ->approved()
            ->where('transaction_date', '<', $date)
            ->sum('quantity');

        return $inbound - $outbound + $adjustments;
    }

    /**
     * Export report as PDF (to be implemented with DomPDF)
     */
    public function exportPdf($reportType, Request $request)
    {
        // This will be implemented after installing DomPDF package
        return redirect()->back()->with('info', 'PDF export feature will be available soon');
    }

    /**
     * Export report as Excel (to be implemented with Laravel Excel)
     */
    public function exportExcel($reportType, Request $request)
    {
        // This will be implemented after installing Laravel Excel package
        return redirect()->back()->with('info', 'Excel export feature will be available soon');
    }
}
