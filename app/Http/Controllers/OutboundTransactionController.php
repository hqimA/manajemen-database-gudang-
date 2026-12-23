<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OutboundTransactionController extends Controller
{
    /**
     * Display a listing of outbound transactions
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['product', 'creator'])
            ->outbound();

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        //Filter by status
        if ($request->has('status') && $request->status) {
            $query->status($request->status);
        }

        $transactions = $query->latest('transaction_date')->paginate(20);

        return view('transactions.outbound.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new outbound transaction
     */
    public function create()
    {
        $products = Product::with('inventories')->orderBy('name')->get();

        // Calculate available stock for each product
        $productsWithStock = $products->map(function ($product) {
            $product->available_stock = $product->getAvailableStock();
            return $product;
        });

        return view('transactions.outbound.create', compact('productsWithStock'));
    }

    /**
     * Store a newly created outbound transaction
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_date' => 'required|date|before_or_equal:today',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'destination' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = Product::findOrFail($request->product_id);
        $availableStock = $product->getAvailableStock();

        // Check if sufficient stock is available
        if ($request->quantity > $availableStock) {
            return redirect()->back()
                ->with('error', "Insufficient stock. Available: {$availableStock} {$product->unit_of_measure}")
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Get product price
            $unitPrice = $product->price_per_unit;
            $totalPrice = $request->quantity * $unitPrice;

            // Create transaction record
            $transaction = Transaction::create([
                'transaction_date' => $request->transaction_date,
                'transaction_type' => Transaction::TYPE_OUTBOUND,
                'status' => Transaction::STATUS_APPROVED, // Auto-approve outbound
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'destination' => $request->destination,
                'notes' => $request->notes,
                'created_by' => auth()->id(),
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Reduce inventory quantity (FIFO - First In, First Out)
            $remainingQuantity = $request->quantity;
            $inventories = Inventory::where('product_id', $request->product_id)
                ->where('quantity', '>', 0)
                ->orderBy('entry_date')
                ->get();

            foreach ($inventories as $inventory) {
                if ($remainingQuantity <= 0) {
                    break;
                }

                if ($inventory->quantity >= $remainingQuantity) {
                    // This inventory has enough quantity
                    $inventory->quantity -= $remainingQuantity;
                    $inventory->save();
                    $remainingQuantity = 0;
                } else {
                    // Deplete this inventory and move to next
                    $remainingQuantity -= $inventory->quantity;
                    $inventory->quantity = 0;
                    $inventory->save();
                }
            }

            if ($remainingQuantity > 0) {
                throw new \Exception('Stock calculation error. Please contact administrator.');
            }

            // Log audit trail
            $this->logAudit('create', $transaction);

            DB::commit();

            return redirect()->route('transactions.outbound.index')
                ->with('success', 'Outbound transaction created successfully. Stock has been updated.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Failed to create transaction: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified outbound transaction
     */
    public function show(Transaction $transaction)
    {
        if (!$transaction->isOutbound()) {
            abort(404, 'Transaction not found');
        }

        $transaction->load(['product', 'creator', 'approver']);

        return view('transactions.outbound.show', compact('transaction'));
    }

    /**
     * Log audit trail
     */
    private function logAudit($action, $transaction, $oldValues = null)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => Transaction::class,
            'model_id' => $transaction->id,
            'old_values' => $oldValues,
            'new_values' => $transaction->toArray(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
